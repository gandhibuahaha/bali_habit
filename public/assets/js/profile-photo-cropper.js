/* BaliHabit Parent Profile Photo Cropper
 * Runs before the existing multipart form submission. The server field name remains foto_profil.
 * No external library, route, controller, or database changes are required.
 */
(() => {
  'use strict';

  const input = document.querySelector('[data-profile-photo-crop]');
  if (!input) return;

  const modal = document.getElementById('profilePhotoCropModal');
  const viewport = document.getElementById('profilePhotoCropViewport');
  const canvas = document.getElementById('profilePhotoCropCanvas');
  const zoomControl = document.getElementById('profilePhotoCropZoom');
  const errorLabel = document.getElementById('profilePhotoCropError');
  const applyButton = document.getElementById('profilePhotoCropApply');
  const cancelButtons = [
    document.getElementById('profilePhotoCropCancel'),
    document.getElementById('profilePhotoCropClose'),
    document.getElementById('profilePhotoCropBackdrop')
  ];

  const preview = document.getElementById(input.dataset.previewTarget || '');
  const placeholder = document.getElementById(input.dataset.placeholderTarget || '');
  const uploadError = document.getElementById(input.dataset.errorTarget || '');
  const form = document.getElementById(input.getAttribute('form'));
  const context = canvas.getContext('2d');
  const MAX_UPLOAD_BYTES = 2 * 1024 * 1024;
  const OUTPUT_SIZE = 512;
  const CROP_DIAMETER_RATIO = 0.88;

  let sourceImage = null;
  let sourceUrl = null;
  let acceptedFile = null;
  let acceptedPreviewUrl = null;
  let baseScale = 1;
  let zoom = 1;
  let imageLeft = 0;
  let imageTop = 0;
  let viewportWidth = 0;
  let viewportHeight = 0;
  let dragging = false;
  let lastPointer = null;
  let busy = false;

  if (!modal || !viewport || !canvas || !context || !zoomControl || !applyButton || !preview || !uploadError || !form) {
    console.error('[BaliHabit Cropper] Elemen crop foto tidak lengkap. Upload foto lama tetap tersedia.');
    return;
  }

  function setMessage(message) {
    uploadError.textContent = message || '';
    uploadError.classList.toggle('hidden', !message);
  }

  function showCropError(message) {
    errorLabel.textContent = message;
    errorLabel.classList.remove('hidden');
  }

  function hideCropError() {
    errorLabel.textContent = '';
    errorLabel.classList.add('hidden');
  }

  function restoreAcceptedFile() {
    try {
      const transfer = new DataTransfer();
      if (acceptedFile) transfer.items.add(acceptedFile);
      input.files = transfer.files;
    } catch (error) {
      input.value = '';
    }
  }

  function clampImagePosition() {
    const scale = baseScale * zoom;
    const renderedWidth = sourceImage.naturalWidth * scale;
    const renderedHeight = sourceImage.naturalHeight * scale;
    imageLeft = Math.min(0, Math.max(viewportWidth - renderedWidth, imageLeft));
    imageTop = Math.min(0, Math.max(viewportHeight - renderedHeight, imageTop));
  }

  function configureCanvas() {
    const rect = viewport.getBoundingClientRect();
    viewportWidth = rect.width;
    viewportHeight = rect.height;
    const ratio = Math.max(1, Math.min(window.devicePixelRatio || 1, 2));
    canvas.width = Math.round(viewportWidth * ratio);
    canvas.height = Math.round(viewportHeight * ratio);
    context.setTransform(ratio, 0, 0, ratio, 0, 0);
  }

  function drawImage() {
    if (!sourceImage || !viewportWidth || !viewportHeight) return;
    const scale = baseScale * zoom;
    const renderedWidth = sourceImage.naturalWidth * scale;
    const renderedHeight = sourceImage.naturalHeight * scale;
    context.clearRect(0, 0, viewportWidth, viewportHeight);
    context.fillStyle = '#F8FAFC';
    context.fillRect(0, 0, viewportWidth, viewportHeight);
    context.drawImage(sourceImage, imageLeft, imageTop, renderedWidth, renderedHeight);
  }

  function fitSourceImage() {
    configureCanvas();
    baseScale = Math.max(
      viewportWidth / sourceImage.naturalWidth,
      viewportHeight / sourceImage.naturalHeight
    );
    zoom = 1;
    zoomControl.value = '1';
    imageLeft = (viewportWidth - sourceImage.naturalWidth * baseScale) / 2;
    imageTop = (viewportHeight - sourceImage.naturalHeight * baseScale) / 2;
    drawImage();
  }

  function openModal(file) {
    sourceUrl = URL.createObjectURL(file);
    sourceImage = new Image();
    sourceImage.onload = () => {
      modal.classList.remove('hidden');
      modal.classList.add('flex');
      document.body.classList.add('overflow-hidden');
      hideCropError();
      requestAnimationFrame(fitSourceImage);
    };
    sourceImage.onerror = () => {
      showUploadError('Foto tidak dapat dibaca. Coba pilih gambar JPG atau PNG lain.');
      cleanupSource();
      restoreAcceptedFile();
    };
    sourceImage.src = sourceUrl;
  }

  function cleanupSource() {
    if (sourceUrl) URL.revokeObjectURL(sourceUrl);
    sourceUrl = null;
    sourceImage = null;
    dragging = false;
    lastPointer = null;
  }

  function showUploadError(message) {
    setMessage(message);
  }

  function closeModal(restore = true) {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.classList.remove('overflow-hidden');
    hideCropError();
    if (restore) restoreAcceptedFile();
    cleanupSource();
  }

  function allowedTypes() {
    return (input.accept || 'image/jpeg,image/png')
      .split(',').map((value) => value.trim().toLowerCase()).filter(Boolean);
  }

  function validateSource(file) {
    if (!file) return 'Pilih foto terlebih dahulu.';
    const accepted = allowedTypes();
    if (!accepted.includes(file.type.toLowerCase())) {
      return 'Format foto harus JPG atau PNG.';
    }
    if (file.size > MAX_UPLOAD_BYTES) {
      return 'Ukuran foto maksimal 2 MB.';
    }
    return '';
  }

  input.addEventListener('change', () => {
    const file = input.files && input.files[0];
    if (!file) return;
    setMessage('');
    const validationMessage = validateSource(file);
    if (validationMessage) {
      showUploadError(validationMessage);
      restoreAcceptedFile();
      return;
    }
    openModal(file);
  });

  zoomControl.addEventListener('input', () => {
    if (!sourceImage) return;
    const cropCenterX = viewportWidth / 2;
    const cropCenterY = viewportHeight / 2;
    const oldScale = baseScale * zoom;
    const sourceCenterX = (cropCenterX - imageLeft) / oldScale;
    const sourceCenterY = (cropCenterY - imageTop) / oldScale;
    zoom = Number(zoomControl.value) || 1;
    const newScale = baseScale * zoom;
    imageLeft = cropCenterX - sourceCenterX * newScale;
    imageTop = cropCenterY - sourceCenterY * newScale;
    clampImagePosition();
    drawImage();
  });

  canvas.addEventListener('pointerdown', (event) => {
    if (!sourceImage || busy) return;
    dragging = true;
    lastPointer = { x: event.clientX, y: event.clientY };
    canvas.setPointerCapture(event.pointerId);
  });

  canvas.addEventListener('pointermove', (event) => {
    if (!dragging || !lastPointer || !sourceImage) return;
    imageLeft += event.clientX - lastPointer.x;
    imageTop += event.clientY - lastPointer.y;
    lastPointer = { x: event.clientX, y: event.clientY };
    clampImagePosition();
    drawImage();
  });

  function stopDragging() {
    dragging = false;
    lastPointer = null;
  }
  canvas.addEventListener('pointerup', stopDragging);
  canvas.addEventListener('pointercancel', stopDragging);
  canvas.addEventListener('lostpointercapture', stopDragging);

  function canvasBlob(outputCanvas, quality) {
    return new Promise((resolve, reject) => {
      outputCanvas.toBlob((blob) => {
        if (blob) resolve(blob);
        else reject(new Error('Browser tidak dapat memproses foto ini.'));
      }, 'image/jpeg', quality);
    });
  }

  async function createCroppedFile() {
    const scale = baseScale * zoom;
    const frameSize = Math.min(viewportWidth, viewportHeight) * CROP_DIAMETER_RATIO;
    const frameLeft = (viewportWidth - frameSize) / 2;
    const frameTop = (viewportHeight - frameSize) / 2;
    const sourceX = Math.max(0, (frameLeft - imageLeft) / scale);
    const sourceY = Math.max(0, (frameTop - imageTop) / scale);
    const sourceSize = Math.min(
      frameSize / scale,
      sourceImage.naturalWidth - sourceX,
      sourceImage.naturalHeight - sourceY
    );

    const outputCanvas = document.createElement('canvas');
    outputCanvas.width = OUTPUT_SIZE;
    outputCanvas.height = OUTPUT_SIZE;
    const outputContext = outputCanvas.getContext('2d');
    if (!outputContext || sourceSize <= 0) throw new Error('Area crop tidak valid. Atur ulang posisi foto.');

    outputContext.fillStyle = '#FFFFFF';
    outputContext.fillRect(0, 0, OUTPUT_SIZE, OUTPUT_SIZE);
    outputContext.drawImage(
      sourceImage,
      sourceX, sourceY, sourceSize, sourceSize,
      0, 0, OUTPUT_SIZE, OUTPUT_SIZE
    );

    let blob = await canvasBlob(outputCanvas, 0.9);
    for (const quality of [0.82, 0.74, 0.66]) {
      if (blob.size <= MAX_UPLOAD_BYTES) break;
      blob = await canvasBlob(outputCanvas, quality);
    }
    if (blob.size > MAX_UPLOAD_BYTES) {
      const smallerCanvas = document.createElement('canvas');
      smallerCanvas.width = 384;
      smallerCanvas.height = 384;
      const smallerContext = smallerCanvas.getContext('2d');
      smallerContext.fillStyle = '#FFFFFF';
      smallerContext.fillRect(0, 0, 384, 384);
      smallerContext.drawImage(outputCanvas, 0, 0, 384, 384);
      blob = await canvasBlob(smallerCanvas, 0.72);
    }
    if (blob.size > MAX_UPLOAD_BYTES) throw new Error('Hasil crop masih terlalu besar. Coba pilih foto lain.');

    const originalName = (input.files[0]?.name || 'foto-profil').replace(/\.[^.]+$/, '');
    return new File([blob], `${originalName}-crop.jpg`, {
      type: 'image/jpeg',
      lastModified: Date.now()
    });
  }

  applyButton.addEventListener('click', async () => {
    if (!sourceImage || busy) return;
    busy = true;
    applyButton.disabled = true;
    applyButton.textContent = 'Memproses...';
    hideCropError();

    try {
      const croppedFile = await createCroppedFile();
      const transfer = new DataTransfer();
      transfer.items.add(croppedFile);
      input.files = transfer.files;
      acceptedFile = croppedFile;

      if (acceptedPreviewUrl) URL.revokeObjectURL(acceptedPreviewUrl);
      acceptedPreviewUrl = URL.createObjectURL(croppedFile);
      preview.src = acceptedPreviewUrl;
      preview.classList.remove('hidden');
      if (placeholder) placeholder.classList.add('hidden');
      setMessage('');
      closeModal(false);
    } catch (error) {
      showCropError(error.message || 'Foto gagal diproses. Silakan coba kembali.');
    } finally {
      busy = false;
      applyButton.disabled = false;
      applyButton.textContent = 'Gunakan Foto';
    }
  });

  cancelButtons.forEach((button) => {
    if (button) button.addEventListener('click', () => {
      if (busy) return;
      closeModal(true);
    });
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && !modal.classList.contains('hidden') && !busy) {
      closeModal(true);
    }
  });

  window.addEventListener('resize', () => {
    if (!modal.classList.contains('hidden') && sourceImage) fitSourceImage();
  });
})();
