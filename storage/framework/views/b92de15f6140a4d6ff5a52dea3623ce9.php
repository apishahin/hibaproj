  
  <script>
    window.__t = window.__t || function (s) {
      if (typeof s !== 'string') return s;
      var map = <?php echo json_encode(app()->getLocale() === 'en' ? (\Illuminate\Support\Facades\Lang::get('ui') ?? []) : [], 15, 512) ?>;
      return Object.prototype.hasOwnProperty.call(map, s) ? map[s] : s;
    };
  </script>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/partials/t-inline.blade.php ENDPATH**/ ?>