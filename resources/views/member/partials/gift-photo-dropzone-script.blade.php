<script>
(() => {
  document.querySelectorAll('[data-photo-dropzone]').forEach((zone) => {
    const input = document.getElementById(zone.dataset.photoDropzone);
    if (!input) return;

    const note = zone.parentElement?.querySelector('[data-photo-capacity-note]');
    const maxTotal = Number(input.dataset.maxTotal || input.dataset.maxCount || 0);
    const existingTotal = Number(input.dataset.existingCount || 0);
    const photosRequired = input.dataset.photosRequired === '1';
    const removedCount = () => document.querySelectorAll('[data-remove-existing-photo]:checked').length;
    const capacity = () => Math.max(0, maxTotal - Math.max(0, existingTotal - removedCount()));
    let selectedFiles = [...(input.files || [])];
    let applyingFiles = false;

    const renderPreviews = () => {
      const box = document.getElementById(input.dataset.preview);
      if (!box) return;
      box.replaceChildren();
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
        const count = selectedFiles.length;
        note.textContent = count > maxNew
          ? 'নির্বাচিত নতুন ছবির সংখ্যা সীমার বেশি—কিছু ছবি সরিয়ে আবার বাছুন।'
          : 'আর ' + Math.max(0, maxNew - count) + 'টি নতুন ছবি যোগ করতে পারবেন।';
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

    const appendFiles = (files) => {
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
        alert('সর্বোচ্চ ' + capacity() + 'টি নতুন ছবি যোগ করতে পারবেন।');
        restoreSelection();
        return;
      }
      const maxKb = Number(input.dataset.maxSizeKb || 0);
      if (maxKb && merged.some((file) => file.size > maxKb * 1024)) {
        alert('প্রতিটি ছবি সর্বোচ্চ ' + (maxKb / 1024).toFixed(1) + 'MB হতে পারবে।');
        restoreSelection();
        return;
      }

      selectedFiles = merged;
      restoreSelection();
    };

    // Picking again adds to the current selection instead of silently replacing it.
    input.addEventListener('change', () => {
      if (applyingFiles) { refresh(); return; }
      const justPicked = [...(input.files || [])];
      if (justPicked.length) appendFiles(justPicked);
      else restoreSelection();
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
