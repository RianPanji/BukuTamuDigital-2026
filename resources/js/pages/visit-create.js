document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("visitForm");

  // Kamera elements
  const btnStart = document.getElementById("btnStartCamera");
  const btnCapture = document.getElementById("btnCapture");
  const btnRetake = document.getElementById("btnRetake");
  const btnCancelCamera = document.getElementById("btnCancelCamera");

  const cameraIdle = document.getElementById("cameraIdle");
  const cameraLoading = document.getElementById("cameraLoading");
  const cameraLive = document.getElementById("cameraLive");
  const cameraPreviewWrap = document.getElementById("cameraPreviewWrap");

  const video = document.getElementById("cameraVideo");
  const photoPreview = document.getElementById("photoPreview");
  const photoInput = document.getElementById("photo_data");

  // Signature elements
  const canvas = document.getElementById("signatureCanvas");
  const signatureInput = document.getElementById("signature_data");
  const clearBtn = document.getElementById("btnClear");
  const sigHint = document.getElementById("sigHint");

  if (!form) return;

  // =========================
  // Kamera
  // =========================
  let stream = null;

  function setCameraState(state) {
    if (cameraIdle) cameraIdle.classList.toggle("hidden", state !== "idle");
    if (cameraLoading) cameraLoading.classList.toggle("hidden", state !== "loading");
    if (cameraLive) cameraLive.classList.toggle("hidden", state !== "live");
    if (cameraPreviewWrap) cameraPreviewWrap.classList.toggle("hidden", state !== "preview");
  }

  function isSecureContextForCamera() {
    // iPhone Safari butuh HTTPS (atau localhost, tapi ini bukan localhost di iPhone)
    return window.isSecureContext || location.protocol === "https:";
  }

  async function startCamera() {
    if (!video) return;

    // cek keamanan context
    if (!isSecureContextForCamera()) {
      alert("Kamera hanya bisa digunakan jika website dibuka lewat HTTPS.");
      return;
    }

    setCameraState("loading");

    // stop stream lama jika ada
    stopCamera();

    try {
      // 1) Coba kamera depan dulu
      stream = await navigator.mediaDevices.getUserMedia({
        video: { facingMode: "user" },
        audio: false,
      });
    } catch (err1) {
      try {
        // 2) Fallback: browser pilih kamera terbaik
        stream = await navigator.mediaDevices.getUserMedia({
          video: true,
          audio: false,
        });
      } catch (err2) {
        console.error("Camera error:", err2);
        setCameraState("idle");

        alert(
          "Kamera tidak bisa dibuka.\n\n" +
            "Penyebab paling umum:\n" +
            "1) Bukan HTTPS\n" +
            "2) Izin kamera Safari belum Allow\n" +
            "3) Kamera sedang dipakai aplikasi lain\n"
        );
        return;
      }
    }

    video.srcObject = stream;

    // penting untuk iPhone: pastikan atribut ini ada
    video.setAttribute("playsinline", "");
    video.muted = true;

    await new Promise((resolve) => {
      const onLoaded = () => {
        video.removeEventListener("loadedmetadata", onLoaded);
        resolve();
      };
      video.addEventListener("loadedmetadata", onLoaded);
    });

    try {
      await video.play();
    } catch (e) {
      console.error("Video play error:", e);
      alert("Video kamera tidak bisa diputar. Coba refresh dan izinkan kamera lagi.");
      stopCamera();
      setCameraState("idle");
      return;
    }

    setCameraState("live");
  }

  function stopCamera() {
    if (!stream) return;
    stream.getTracks().forEach((t) => t.stop());
    stream = null;
    if (video) video.srcObject = null;
  }

  function capturePhoto() {
    if (!stream || !video) {
      alert("Kamera belum aktif. Klik 'Buka Kamera' dulu.");
      return;
    }

    const w = video.videoWidth;
    const h = video.videoHeight;

    if (!w || !h) {
      alert("Kamera belum siap. Coba beberapa detik lagi.");
      return;
    }

    const tempCanvas = document.createElement("canvas");
    tempCanvas.width = w;
    tempCanvas.height = h;

    const ctx = tempCanvas.getContext("2d");
    ctx.drawImage(video, 0, 0, w, h);

    const dataUrl = tempCanvas.toDataURL("image/jpeg", 0.85);
    if (photoInput) photoInput.value = dataUrl;

    if (photoPreview) {
      photoPreview.src = dataUrl;
    }

    stopCamera();
    setCameraState("preview");
  }

  function retakePhoto() {
    if (photoInput) photoInput.value = "";
    if (photoPreview) photoPreview.src = "";
    startCamera();
  }

  function cancelCamera() {
    stopCamera();
    setCameraState("idle");
  }

  if (btnStart) btnStart.addEventListener("click", startCamera);
  if (btnCapture) btnCapture.addEventListener("click", capturePhoto);
  if (btnRetake) btnRetake.addEventListener("click", retakePhoto);
  if (btnCancelCamera) btnCancelCamera.addEventListener("click", cancelCamera);

  setCameraState(photoInput && photoInput.value ? "preview" : "idle");
  if (photoInput && photoInput.value && photoPreview) {
    photoPreview.src = photoInput.value;
  }

  window.addEventListener("beforeunload", () => stopCamera());

  // =========================
  // Signature canvas
  // =========================
  if (canvas) {
    const sigCtx = canvas.getContext("2d");

    function resizeSignatureCanvas() {
      const rect = canvas.getBoundingClientRect();
      const ratio = window.devicePixelRatio || 1;

      sigCtx.setTransform(1, 0, 0, 1, 0, 0);
      canvas.width = rect.width * ratio;
      canvas.height = rect.height * ratio;
      sigCtx.scale(ratio, ratio);

      sigCtx.lineWidth = 2;
      sigCtx.lineCap = "round";
      sigCtx.strokeStyle = "#0f172a";
    }

    function canvasIsEmpty() {
      const blank = document.createElement("canvas");
      blank.width = canvas.width;
      blank.height = canvas.height;
      return canvas.toDataURL() === blank.toDataURL();
    }

    function updateHint() {
      if (!sigHint) return;
      sigHint.classList.toggle("hidden", !canvasIsEmpty());
    }

    resizeSignatureCanvas();

    window.addEventListener("resize", () => {
      const prev = canvas.toDataURL("image/png");
      resizeSignatureCanvas();

      const img = new Image();
      img.onload = () => {
        sigCtx.drawImage(
          img,
          0,
          0,
          canvas.getBoundingClientRect().width,
          canvas.getBoundingClientRect().height
        );
        updateHint();
      };
      img.src = prev;
    });

    let drawing = false;
    let lastX = 0,
      lastY = 0;

    function getPos(e) {
      const rect = canvas.getBoundingClientRect();
      const clientX = e.touches ? e.touches[0].clientX : e.clientX;
      const clientY = e.touches ? e.touches[0].clientY : e.clientY;
      return { x: clientX - rect.left, y: clientY - rect.top };
    }

    function startDraw(e) {
      drawing = true;
      const pos = getPos(e);
      lastX = pos.x;
      lastY = pos.y;
      updateHint();
    }

    function draw(e) {
      if (!drawing) return;
      e.preventDefault();
      const pos = getPos(e);

      sigCtx.beginPath();
      sigCtx.moveTo(lastX, lastY);
      sigCtx.lineTo(pos.x, pos.y);
      sigCtx.stroke();

      lastX = pos.x;
      lastY = pos.y;
      updateHint();
    }

    function endDraw() {
      drawing = false;
      updateHint();
    }

    canvas.addEventListener("mousedown", startDraw);
    canvas.addEventListener("mousemove", draw);
    canvas.addEventListener("mouseup", endDraw);
    canvas.addEventListener("mouseleave", endDraw);

    canvas.addEventListener("touchstart", startDraw, { passive: false });
    canvas.addEventListener("touchmove", draw, { passive: false });
    canvas.addEventListener("touchend", endDraw);

    if (clearBtn) {
      clearBtn.addEventListener("click", () => {
        sigCtx.clearRect(0, 0, canvas.width, canvas.height);
        if (signatureInput) signatureInput.value = "";
        updateHint();
      });
    }

    updateHint();

    // =========================
    // Submit validation
    // =========================
    form.addEventListener("submit", (e) => {
      if (!photoInput || !photoInput.value || !photoInput.value.startsWith("data:image/")) {
        e.preventDefault();
        alert("Foto belum diambil. Silakan ambil foto terlebih dahulu.");
        return;
      }

      if (canvasIsEmpty()) {
        e.preventDefault();
        alert("Tanda tangan masih kosong. Silakan tanda tangan terlebih dahulu.");
        return;
      }

      if (signatureInput) signatureInput.value = canvas.toDataURL("image/png");
    });
  }
});
