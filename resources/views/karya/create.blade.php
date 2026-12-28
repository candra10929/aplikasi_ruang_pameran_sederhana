<!doctype html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Unggah Karya – KitaPamer</title>
  <meta name="description" content="Bagikan kreativitas Anda dengan komunitas KitaPamer." />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <link rel="icon" href="{{ asset('images/Logo_KitaPamer.png') }}" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Roboto:wght@700;900&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/upload.css') }}" />
</head>

<body>
  <header class="site-header">
    <div class="header-inner">
      <a href="#" class="brand" aria-label="KitaPamer – beranda">
        <img src="{{ asset('images/Logo_KitaPamer.png') }}" alt="KitaPamer" />
      </a>

      <button type="button" class="btn-hamburger" id="menuToggle" aria-label="Buka menu" aria-expanded="false"
        aria-controls="mainNav">
        <span></span><span></span><span></span>
      </button>

      <nav class="main-nav" id="mainNav" aria-label="Navigasi utama">
        <a href="dashboard" class="nav-link">Dashboard</a>
        <a href="profil" class="nav-link">Profil</a>
        <button type="button" class="btn-logout">Logout</button>
      </nav>
    </div>
  </header>

  <main class="page">
    <section class="page-intro">
      <h1>Unggah Karya Anda</h1>
      <p>
        Bagikan kreativitas Anda dengan komunitas. Unggah karya terbaik Anda
        dalam berbagai bentuk, seperti gambar, ilustrasi, foto, atau karya
        digital lainnya.
      </p>
    </section>

    <form id="uploadForm" class="card" data-url="{{ route('karya.store') }}" novalidate>
      <!-- File karya -->
      <div class="field">
        <span class="label" id="fileLabel">File Karya</span>
        <div id="dropzone" class="dropzone" role="button" tabindex="0" aria-labelledby="fileLabel dropText">
          <svg class="dz-icon" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3.2"
            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M18 46h-1a11 11 0 0 1-1.6-21.9A16 16 0 0 1 46.6 22 12 12 0 0 1 46 46h-2" />
            <path d="M32 54V30M23 38l9-9 9 9" />
          </svg>
          <p id="dropText" class="dz-title">
            Seret dan lepas file di sini, atau klik untuk memilih file
          </p>
          <p class="dz-hint">
            Format yang didukung: JPG, PNG, GIF, WEBP<br />Ukuran
            maksimal: 20 MB
          </p>
          <input type="file" id="fileInput"
            accept=".jpg,.jpeg,.png,.gif,.webp,image/jpeg,image/png,image/gif,image/webp" hidden />
        </div>
        <p id="fileError" class="error" role="alert" hidden></p>
      </div>

      <!-- Video: link YouTube -->
      <div class="field">
        <label class="label" for="youtubeUrl">Link YouTube <span class="label-note">(untuk video, sebagai pengganti file)</span></label>
        <input type="text" inputmode="url" id="youtubeUrl" name="youtube_url" maxlength="200"
          placeholder="Contoh: https://youtu.be/xxxxxxxxxxx" />
        <p class="error" data-error-for="youtubeUrl" role="alert" hidden></p>
      </div>

      <!-- Pratinjau -->
      <div class="field">
        <span class="label">Pratinjau</span>
        <div class="preview">
          <div id="previewBox" class="preview-box">
            <svg id="previewPlaceholder" viewBox="0 0 100 100" aria-hidden="true">
              <rect width="100" height="100" rx="14" fill="#d9d9d9" />
              <rect x="17" y="17" width="66" height="66" rx="8" fill="#f4f4f4" />
              <rect x="23" y="23" width="54" height="54" rx="3" fill="#c4c4c4" />
              <path d="M23 77 41 54l10 12 8-9 18 20z" fill="#f4f4f4" />
              <circle cx="63" cy="38" r="5" fill="#f4f4f4" />
            </svg>
            <img id="previewImg" alt="Pratinjau karya" hidden />
          </div>
          <div class="preview-info">
            <p id="previewText" class="preview-text">
              Belum ada file yang dipilih
            </p>
            <p id="previewMeta" class="preview-meta" hidden></p>
            <button type="button" id="removeFile" class="btn-link" hidden>
              Hapus
            </button>
          </div>
        </div>
      </div>

      <!-- Judul -->
      <div class="field">
        <label class="label" for="title">Judul Karya <span aria-hidden="true">*</span></label>
        <input type="text" id="title" name="title" placeholder="Contoh: The Fool" maxlength="100" required />
        <p class="error" data-error-for="title" role="alert" hidden></p>
      </div>

      <!-- Deskripsi -->
      <div class="field">
        <label class="label" for="description">Deskripsi <span aria-hidden="true">*</span></label>
        <textarea id="description" name="description" rows="6"
          placeholder="Ceritakan tentang karya Anda, inspirasi, atau makna dibalik karya ini" maxlength="1000"
          required></textarea>
        <p class="error" data-error-for="description" role="alert" hidden></p>
      </div>

      <!-- Tools -->
      <div class="field">
        <label class="label" for="tools"><b>Tools</b>
          <span class="label-note">(pisahkan dengan koma)</span></label>
        <input type="text" id="tools" name="tools" placeholder="Contoh: Procreate, Photoshop, Blender" maxlength="200" />
      </div>

      <!-- Kategori & Kolaborator -->
      <div class="row">
        <div class="field">
          <span class="label" id="categoryLabel">Kategori <span aria-hidden="true">*</span>
            <span class="label-note">(pilih satu atau lebih, maks. {{ \App\Http\Requests\StoreKaryaRequest::MAX_KATEGORI }})</span></span>
          <div id="category" class="check-group" role="group" aria-labelledby="categoryLabel" tabindex="-1">
            @foreach ($kategori as $k)
            <label class="check-chip">
              <input type="checkbox" name="category[]" value="{{ $k->id_kategori }}" />
              <span>{{ $k->jenis_kategori }}</span>
            </label>
            @endforeach
          </div>
          <p class="error" data-error-for="category" role="alert" hidden></p>
        </div>

        <div class="field">
          <label class="label" for="collaborators"><b>Kolaborator</b>
            <span class="label-note">(pisahkan dengan koma)</span></label>
          <input type="text" id="collaborators" name="collaborators" placeholder="Contoh: Budi, Sari" />
        </div>
      </div>

      <div id="progressWrap" class="progress" hidden>
        <div class="progress-bar"><span id="progressFill"></span></div>
        <p id="progressText">Mengunggah… 0%</p>
      </div>

      <button type="submit" id="submitBtn" class="btn-submit">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
          stroke-linejoin="round" aria-hidden="true">
          <path d="M4 15v4a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-4M12 16V4M7 9l5-5 5 5" />
        </svg>
        <span id="submitLabel">Unggah Karya</span>
      </button>

      <p id="formStatus" class="status" role="status" hidden></p>
    </form>
  </main>

  <footer class="site-footer">
    <div class="footer-inner">
      <a href="#" class="brand brand-footer" aria-label="KitaPamer – beranda">
        <img src="{{ asset('images/Logo_KitaPamer.png') }}" alt="KitaPamer" />
      </a>
      <div class="footer-links">
        <p class="footer-title">Kunjungi Kami:</p>
        <a href="https://www.instagram.com/kitapamer/" class="social">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <rect x="3" y="3" width="18" height="18" rx="5" />
            <circle cx="12" cy="12" r="4" />
            <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none" />
          </svg>
          <span>@@KitaPamer</span>
        </a>
        <a href="https://www.youtube.com/@KitaPamerPBLTRPL108" class="social">
          <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path
              d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2C2 8.8 2 12 2 12s0 3.2.4 4.8a2.5 2.5 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8c.4-1.6.4-4.8.4-4.8s0-3.2-.4-4.8ZM10 15V9l5.2 3L10 15Z" />
          </svg>
          <span>@@KitaPamerPBLTRPL108</span>
        </a>
      </div>
    </div>
    <p class="copyright">Copyright © <a href="#">KITAPAMER</a>.</p>
  </footer>
  <script src="{{ asset('js/upload.js') }}"></script>
</body>

</html>
