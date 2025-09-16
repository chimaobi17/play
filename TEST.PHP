<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Translate Test Modal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet"/>
  <style>
    /* Optional: nicer hover effect for modal buttons */
    #translateModal .list-group-item {
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 10px;
    }
  </style>
</head>
<body>
  <div class="container py-5 text-center">
    <h1>Translate Page</h1>
    <button class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#translateModal">
      Choose Language
    </button>
  </div>

  <!-- Hidden Google Translate Container -->
  <div id="google_translate_element" style="display:none;"></div>

  <!-- Modal -->
  <div class="modal fade" id="translateModal" tabindex="-1" aria-labelledby="translateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="translateModalLabel">Select Language</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="list-group">
            <button type="button" class="list-group-item list-group-item-action" data-lang="en">
              <i class="bi bi-flag-fill text-primary"></i> English
            </button>
            <button type="button" class="list-group-item list-group-item-action" data-lang="fr">
              <i class="bi bi-flag-fill text-secondary"></i> French
            </button>
            <button type="button" class="list-group-item list-group-item-action" data-lang="es">
              <i class="bi bi-flag-fill text-success"></i> Spanish
            </button>
            <button type="button" class="list-group-item list-group-item-action" data-lang="de">
              <i class="bi bi-flag-fill text-warning"></i> German
            </button>
            <button type="button" class="list-group-item list-group-item-action" data-lang="it">
              <i class="bi bi-flag-fill text-danger"></i> Italian
            </button>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-danger" id="resetTranslation">Reset to English</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Google Translate Script -->
  <script type="text/javascript">
    function googleTranslateElementInit() {
      new google.translate.TranslateElement(
        {pageLanguage: 'en', includedLanguages: 'en,fr,es,de,it'},
        'google_translate_element'
      );

      // Apply saved user language if available
      const savedLang = localStorage.getItem('userLang');
      if (savedLang && savedLang !== 'en') {
        const interval = setInterval(() => {
          const select = document.querySelector('#google_translate_element select');
          if (select) {
            select.value = savedLang;
            select.dispatchEvent(new Event('change'));
            clearInterval(interval);
          }
        }, 100);
      }
    }
  </script>
  <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

  <!-- Modal Language Selection Script -->
  <script>
    function changeLanguage(lang) {
      const interval = setInterval(() => {
        const select = document.querySelector('#google_translate_element select');
        if (select) {
          select.value = lang;
          select.dispatchEvent(new Event('change'));
          clearInterval(interval);

          // Save user selection to localStorage
          if (lang !== 'en') {
            localStorage.setItem('userLang', lang);
          } else {
            localStorage.removeItem('userLang');
          }

          // Close the modal manually
          const modalEl = document.getElementById('translateModal');
          const modal = bootstrap.Modal.getInstance(modalEl);
          if (modal) modal.hide();
        }
      }, 100);
    }

    // Add click listeners to modal buttons
    document.querySelectorAll('#translateModal .list-group-item').forEach(btn => {
      btn.addEventListener('click', () => {
        const lang = btn.getAttribute('data-lang');
        changeLanguage(lang);
      });
    });

    // Reset translation to English
    document.getElementById('resetTranslation').addEventListener('click', () => {
      changeLanguage('en'); // reset to English
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
