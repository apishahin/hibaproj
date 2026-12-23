<script>
(() => {
  document.querySelectorAll('[data-voice]').forEach((button) => {
    button.addEventListener('click', () => {
      const field = document.querySelector(`[name="${button.dataset.voice}"]`);
      const status = document.querySelector(`[data-voice-status="${button.dataset.voice}"]`);
      const Speech = window.SpeechRecognition || window.webkitSpeechRecognition;

      if (!field || !status) return;
      if (!Speech) {
        status.textContent = '{{ __t("এই ব্রাউজারে ভয়েস টাইপিং সমর্থিত নয়; হাতে লিখুন।") }}';
        return;
      }

      try {
        const recognition = new Speech();
        recognition.lang = 'bn-BD';
        recognition.interimResults = false;
        recognition.maxAlternatives = 1;
        status.textContent = '{{ __t("শুনছি…") }}';
        button.setAttribute('aria-pressed', 'true');
        button.classList.add('bg-primary', 'text-on-primary');

        recognition.onresult = (event) => {
          const text = event.results[0][0].transcript;
          const start = field.selectionStart ?? field.value.length;
          const end = field.selectionEnd ?? start;
          const left = field.value.slice(0, start);
          const right = field.value.slice(end);
          const insert = (left && !/\s$/.test(left) ? ' ' : '') + text + (right && !/^\s/.test(right) ? ' ' : '');
          field.setRangeText(insert, start, end, 'end');
          field.dispatchEvent(new Event('input', { bubbles: true }));
          status.textContent = '{{ __t("কথা লেখায় যোগ হয়েছে।") }}';
        };

        recognition.onerror = () => {
          status.textContent = '{{ __t("মাইক্রোফোন অনুমতি বা সংযোগ পাওয়া যায়নি।") }}';
        };

        recognition.onend = () => {
          button.setAttribute('aria-pressed', 'false');
          button.classList.remove('bg-primary', 'text-on-primary');
          if (status.textContent === '{{ __t("শুনছি…") }}') status.textContent = '';
        };

        recognition.start();
      } catch (error) {
        button.setAttribute('aria-pressed', 'false');
        button.classList.remove('bg-primary', 'text-on-primary');
        status.textContent = '{{ __t("ভয়েস টাইপিং শুরু করা যায়নি।") }}';
      }
    });
  });
})();
</script>
