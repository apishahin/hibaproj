<script>
(() => {
  document.querySelectorAll('[data-photo-dropzone]').forEach((zone) => {
    const input = document.getElementById(zone.dataset.photoDropzone);
    if (!input) return;

    const note = zone.parentElement?.querySelector('[data-photo-capacity-note]');
    const formatCount = (value) => {
      const digits = '০১২৩৪৫৬৭৮৯';
      return note?.dataset.numberLocale === 'bn'
        ? String(value).replace(/[0-9]/g, (digit) => digits[Number(digit)])
        : String(value);
    };
    const maxTotal = Number(input.dataset.maxTotal || input.dataset.maxCount || 0);
    const existingTotal = Number(input.dataset.existingCount || 0);
    const photosRequired = input.dataset.photosRequired === '1';
    const removedCount = () => document.querySelectorAll('[data-remove-existing-photo]:checked').length;
    const capacity = () => Math.max(0, maxTotal - Math.max(0, existingTotal - removedCount()));
    let selectedFiles = [...(input.files || [])];
    let applyingFiles = false;
    let compressing = false;
    const cameraInput = zone.parentElement?.querySelector('[data-photo-camera-for]');
    const cameraButton = zone.parentElement?.querySelector('[data-open-photo-camera]');
    const compressionStatus = zone.parentElement?.querySelector('[data-photo-compression-status]');
    const submitButton = input.closest('form')?.querySelector('button[type="submit"], input[type="submit"]');
    const setCompressionStatus = (message) => {
      if (!compressionStatus) return;
      compressionStatus.textContent = message;
      compressionStatus.classList.toggle('hidden', !message);
    };

    const renderPreviews = () => {
      const box = document.getElementById(input.dataset.preview);
      if (!box) return;
      box.replaceChildren();
      box.hidden = selectedFiles.length === 0;
      if (box.hidden) return;
      selectedFiles.forEach((file, index) => {
        if (!file.type.startsWith('image/')) return;
        const url = URL.createObjectURL(file);
        const figure = document.createElement('figure');
        figure.className = 'relative aspect-[4/3] rounded-lg overflow-hidden border border-outline-variant bg-surface-container';
        const image = document.createElement('img');
        image.src = url;
        image.alt = file.name;
        image.className = 'w-full h-full object-cover';
        image.onload = () => URL.revokeObjectURL(url);
        const size = document.createElement('figcaption');
        size.className = 'absolute bottom-1 left-1 rounded bg-inverse-surface/70 text-white px-1.5 py-0.5 text-[10px]';
        size.textContent = (file.size / 1024 / 1024).toFixed(1) + ' MB';
        const remove = document.createElement('button');
        remove.type = 'button';
        remove.setAttribute('data-remove-selected-photo', String(index));
        remove.setAttribute('aria-label', 'ছবিটি সরান');
        remove.title = 'ছবিটি সরান';
        remove.className = 'absolute right-1 top-1 z-10 inline-flex h-8 w-8 items-center justify-center rounded-full bg-inverse-surface/80 text-white shadow hover:bg-error focus:outline-none focus:ring-2 focus:ring-primary';
        const removeIcon = document.createElement('span');
        removeIcon.className = 'material-symbols-outlined text-[18px]';
        removeIcon.textContent = 'close';
        remove.append(removeIcon);
        remove.addEventListener('click', (event) => {
          event.preventDefault();
          event.stopPropagation();
          selectedFiles.splice(index, 1);
          restoreSelection();
        });
        figure.append(image, size, remove);
        box.append(figure);
      });
    };

    const refresh = () => {
      const remaining = Math.max(0, existingTotal - removedCount());
      const maxNew = capacity();
      input.dataset.maxCount = String(maxNew);
      input.required = photosRequired && remaining === 0;
      renderPreviews();
      if (note) {
        note.textContent = 'সর্বোচ্চ ' + formatCount(maxTotal) + 'টি ছবি (পরিষ্কার আলোয় তোলা ছবি দেওয়ার অনুরোধ করা হলো)';
      }
    };

    const restoreSelection = () => {
      const transfer = new DataTransfer();
      selectedFiles.forEach((file) => transfer.items.add(file));
      applyingFiles = true;
      input.files = transfer.files;
      input.dispatchEvent(new Event('change', { bubbles: true }));
      applyingFiles = false;
      refresh();
    };

    const shrinkPhoto = async (file) => {
      let decoded;
      let revokeUrl = null;
      if ('createImageBitmap' in window) {
        try {
          const bitmap = await createImageBitmap(file, { imageOrientation: 'from-image' });
          decoded = { image: bitmap, width: bitmap.width, height: bitmap.height, close: () => bitmap.close?.() };
        } catch (_) { /* use image element fallback below */ }
      }
      if (!decoded) {
        const url = URL.createObjectURL(file);
        revokeUrl = url;
        const image = await new Promise((resolve, reject) => {
          const element = new Image();
          element.onload = () => resolve(element);
          element.onerror = () => reject(new Error('ছবিটি খোলা যায়নি।'));
          element.src = url;
        });
        decoded = { image, width: image.naturalWidth, height: image.naturalHeight, close: () => {} };
      }

      try {
        const maxDimension = 1600;
        const scale = Math.min(1, maxDimension / Math.max(decoded.width, decoded.height));
        const canvas = document.createElement('canvas');
        canvas.width = Math.max(1, Math.round(decoded.width * scale));
        canvas.height = Math.max(1, Math.round(decoded.height * scale));
        const context = canvas.getContext('2d', { alpha: false });
        if (!context) throw new Error('এই ব্রাউজারে ছবি ছোট করা যাচ্ছে না।');
        context.fillStyle = '#fff';
        context.fillRect(0, 0, canvas.width, canvas.height);
        context.drawImage(decoded.image, 0, 0, canvas.width, canvas.height);

        const maxKb = Number(input.dataset.maxSizeKb || 3072);
        const maxBytes = maxKb * 1024;
        const targetBytes = Math.min(750 * 1024, Math.floor(maxBytes * 0.7));
        const encode = (quality) => new Promise((resolve, reject) => {
          canvas.toBlob((blob) => blob ? resolve(blob) : reject(new Error('ছবি ছোট করা যায়নি।')), 'image/jpeg', quality);
        });
        let blob = null;
        for (const quality of [0.82, 0.72, 0.62, 0.52, 0.42, 0.32]) {
          blob = await encode(quality);
          if (blob.size <= targetBytes) break;
        }

        const baseName = (file.name || 'gift-photo').replace(/\.[^.]+$/, '') || 'gift-photo';
        const optimized = new File([blob], `${baseName}.jpg`, { type: 'image/jpeg', lastModified: Date.now() });
        if (optimized.size < file.size) return optimized;
        if (file.size <= maxBytes) return file;
        if (optimized.size <= maxBytes) return optimized;
        throw new Error('ছবিটি নির্ধারিত সাইজে ছোট করা যায়নি। ছোট করে আবার তুলুন।');
      } finally {
        decoded.close();
        if (revokeUrl) URL.revokeObjectURL(revokeUrl);
      }
    };

    const appendFiles = async (files) => {
      if (compressing) return;
      const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
      const incoming = [...files].filter((file) => allowedTypes.includes(file.type));
      if (incoming.length !== files.length) alert('শুধু JPG, PNG অথবা WebP ছবি যোগ করা যাবে।');
      if (!incoming.length) return;

      const keys = new Set();
      const merged = [];
      [...selectedFiles, ...incoming].forEach((file) => {
        const key = `${file.name}|${file.size}|${file.lastModified}`;
        if (!keys.has(key)) { keys.add(key); merged.push(file); }
      });

      if (merged.length > capacity()) {
        alert('সর্বোচ্চ ' + formatCount(capacity()) + 'টি নতুন ছবি যোগ করতে পারবেন।');
        restoreSelection();
        return;
      }
      const additions = merged.slice(selectedFiles.length);
      const maxKb = Number(input.dataset.maxSizeKb || 0);
      const maxBytes = maxKb * 1024;
      compressing = true;
      if (cameraButton) cameraButton.disabled = true;
      if (input) input.disabled = true;
      if (submitButton) submitButton.disabled = true;
      setCompressionStatus('ছবি ছোট করা হচ্ছে…');
      // Avoid submitting the unprocessed camera/original files while encoding runs.
      input.value = '';
      try {
        const optimized = [];
        for (let index = 0; index < additions.length; index++) {
          setCompressionStatus('ছবি ছোট করা হচ্ছে ' + formatCount(index + 1) + '/' + formatCount(additions.length) + '…');
          optimized.push(await shrinkPhoto(additions[index]));
        }
        const finalFiles = [...selectedFiles, ...optimized];
        if (maxKb && finalFiles.some((file) => file.size > maxBytes)) {
          throw new Error('প্রতিটি ছবি সর্বোচ্চ ' + (maxKb / 1024).toFixed(1) + 'MB হতে পারবে।');
        }
        selectedFiles = finalFiles;
        restoreSelection();
        setCompressionStatus('ছবি আপলোডের জন্য প্রস্তুত।');
      } catch (error) {
        alert(error.message || 'ছবি প্রস্তুত করা যায়নি।');
        restoreSelection();
      } finally {
        compressing = false;
        if (cameraButton) cameraButton.disabled = false;
        if (input) input.disabled = false;
        if (submitButton) submitButton.disabled = false;
      }
    };

    // Picking again adds to the current selection instead of silently replacing it.
    input.addEventListener('change', (event) => {
      if (applyingFiles) { refresh(); return; }
      const justPicked = [...(input.files || [])];
      if (justPicked.length) {
        // Run before the older form validator so large camera originals can be shrunk first.
        event.stopImmediatePropagation();
        appendFiles(justPicked);
      } else restoreSelection();
    }, true);

    cameraButton?.addEventListener('click', () => cameraInput?.click());
    cameraInput?.addEventListener('change', () => {
      const captured = [...(cameraInput.files || [])];
      cameraInput.value = '';
      if (captured.length) appendFiles(captured);
    });

    zone.addEventListener('click', () => input.click());
    zone.addEventListener('keydown', (event) => {
      if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); input.click(); }
    });
    zone.addEventListener('dragover', (event) => { event.preventDefault(); zone.classList.add('border-primary', 'bg-primary-fixed/30'); });
    zone.addEventListener('dragleave', () => zone.classList.remove('border-primary', 'bg-primary-fixed/30'));
    zone.addEventListener('drop', (event) => {
      event.preventDefault();
      zone.classList.remove('border-primary', 'bg-primary-fixed/30');
      if (event.dataTransfer?.files?.length) appendFiles(event.dataTransfer.files);
    });
    document.querySelectorAll('[data-remove-existing-photo]').forEach((checkbox) => checkbox.addEventListener('change', refresh));
    refresh();
  });
})();
</script>
