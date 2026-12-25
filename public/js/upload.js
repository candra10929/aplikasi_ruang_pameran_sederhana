(() => {
  "use strict";

  const MAX_SIZE = 20 * 1024 * 1024; // 20 MB
  const ALLOWED = {
    "image/jpeg": "JPG",
    "image/png": "PNG",
    "image/gif": "GIF",
    "image/webp": "WEBP",
  };
  // Samakan dengan StoreKaryaRequest::POLA_YOUTUBE
  const YOUTUBE =
    /^(?:https?:\/\/)?(?:(?:www\.|m\.)?youtube\.com\/(?:watch\?(?:[^#\s]*&)?v=|shorts\/|embed\/|live\/)|youtu\.be\/)([A-Za-z0-9_-]{11})(?:[?&#\/]\S*)?$/;

  const $ = (id) => document.getElementById(id);
  const form = $("uploadForm");
  const dropzone = $("dropzone");
  const fileInput = $("fileInput");
  const fileError = $("fileError");
  const previewImg = $("previewImg");
  const youtubeInput = $("youtubeUrl");
  const previewPlaceholder = $("previewPlaceholder");
  const previewText = $("previewText");
  const previewMeta = $("previewMeta");
  const previewBox = $("previewBox");
  const previewWrap = previewBox.closest(".preview");
  const removeBtn = $("removeFile");
  const submitBtn = $("submitBtn");
  const submitLabel = $("submitLabel");
  const progressWrap = $("progressWrap");
  const progressFill = $("progressFill");
  const progressText = $("progressText");
  const formStatus = $("formStatus");

  let currentFile = null;
  let objectUrl = null;

  /* ---------- helpers ---------- */
  const formatSize = (bytes) =>
    bytes >= 1048576
      ? (bytes / 1048576).toFixed(1) + " MB"
      : Math.max(1, Math.round(bytes / 1024)) + " KB";

  const showFileError = (msg) => {
    fileError.textContent = msg;
    fileError.hidden = !msg;
  };

  const setFieldError = (el, msg) => {
    const out = form.querySelector(`[data-error-for="${el.id}"]`);
    el.classList.toggle("invalid", !!msg);
    if (out) {
      out.textContent = msg;
      out.hidden = !msg;
    }
  };

  /* ---------- file handling ---------- */
  function resetPreview() {
    if (objectUrl) URL.revokeObjectURL(objectUrl);
    objectUrl = null;
    previewImg.hidden = true;
    previewImg.removeAttribute("src");
    previewPlaceholder.toggleAttribute("hidden", false);
    previewBox.classList.remove("has-media");
    previewWrap.classList.remove("has-file");
    previewText.textContent = "Belum ada file yang dipilih";
    previewText.classList.remove("has-file");
    previewMeta.hidden = true;
    removeBtn.hidden = true;
  }

  function clearFile() {
    currentFile = null;
    fileInput.value = "";
    resetPreview();
  }

  function handleFile(file) {
    if (!file) return;
    showFileError("");
    youtubeInput.value = "";
    setFieldError(youtubeInput, "");

    if (!ALLOWED[file.type]) {
      clearFile();
      showFileError(
        "Format file tidak didukung. Gunakan JPG, PNG, GIF, atau WEBP.",
      );
      return;
    }
    if (file.size > MAX_SIZE) {
      clearFile();
      showFileError(
        `Ukuran file ${formatSize(file.size)} melebihi batas 20 MB.`,
      );
      return;
    }

    currentFile = file;
    resetPreview();
    objectUrl = URL.createObjectURL(file);
    previewPlaceholder.toggleAttribute("hidden", true);
    previewBox.classList.add("has-media");
    previewWrap.classList.add("has-file");

    previewImg.src = objectUrl;
    previewImg.hidden = false;

    previewText.textContent = file.name;
    previewText.classList.add("has-file");
    previewMeta.textContent = `${ALLOWED[file.type]} · ${formatSize(file.size)}`;
    previewMeta.hidden = false;
    removeBtn.hidden = false;
  }

  /* ---------- link YouTube ---------- */
  function handleLink() {
    const link = youtubeInput.value.trim();
    setFieldError(youtubeInput, "");
    showFileError("");
    if (link) clearFile();
    else if (!currentFile) resetPreview();

    const id = link.match(YOUTUBE)?.[1];
    if (!id) return;
    previewPlaceholder.toggleAttribute("hidden", true);
    previewBox.classList.add("has-media");
    previewWrap.classList.add("has-file");
    previewImg.src = `https://i.ytimg.com/vi/${id}/hqdefault.jpg`;
    previewImg.hidden = false;
    previewText.textContent = link;
    previewText.classList.add("has-file");
    previewMeta.textContent = "Video YouTube";
    previewMeta.hidden = false;
    removeBtn.hidden = false;
  }
  youtubeInput.addEventListener("input", handleLink);

  dropzone.addEventListener("click", () => fileInput.click());
  dropzone.addEventListener("keydown", (e) => {
    if (e.key === "Enter" || e.key === " ") {
      e.preventDefault();
      fileInput.click();
    }
  });
  fileInput.addEventListener("change", () => handleFile(fileInput.files[0]));
  removeBtn.addEventListener("click", () => {
    youtubeInput.value = "";
    clearFile();
  });

  ["dragenter", "dragover"].forEach((ev) =>
    dropzone.addEventListener(ev, (e) => {
      e.preventDefault();
      dropzone.classList.add("dragover");
    }),
  );
  ["dragleave", "drop"].forEach((ev) =>
    dropzone.addEventListener(ev, (e) => {
      e.preventDefault();
      dropzone.classList.remove("dragover");
    }),
  );
  dropzone.addEventListener("drop", (e) => {
    const file = e.dataTransfer.files[0];
    if (file) {
      // sinkronkan ke input agar ikut terkirim bersama form
      try {
        const dt = new DataTransfer();
        dt.items.add(file);
        fileInput.files = dt.files;
      } catch (_) {
        /* browser lama: currentFile tetap dipakai */
      }
      handleFile(file);
    }
  });

  // Cegah browser membuka file bila dijatuhkan di luar dropzone
  ["dragover", "drop"].forEach((ev) =>
    window.addEventListener(ev, (e) => e.preventDefault()),
  );

  /* ---------- validasi ---------- */
  const title = $("title");
  const description = $("description");
  const category = $("category"); // wadah checkbox name="category[]"
  const MAX_KATEGORI = 5; // samakan dengan StoreKaryaRequest::MAX_KATEGORI
  const categoryBoxes = () =>
    Array.from(category.querySelectorAll('input[type="checkbox"]'));
  const selectedCategories = () =>
    categoryBoxes()
      .filter((c) => c.checked)
      .map((c) => c.value);

  function validate() {
    let ok = true;
    let firstBad = null;
    const bad = (el) => {
      ok = false;
      firstBad = firstBad || el;
    };

    const link = youtubeInput.value.trim();
    if (!currentFile && !link) {
      showFileError("Pilih file gambar atau isi link YouTube.");
      bad(dropzone);
    } else showFileError("");

    if (link && !YOUTUBE.test(link)) {
      setFieldError(youtubeInput, "Link YouTube tidak valid.");
      bad(youtubeInput);
    } else setFieldError(youtubeInput, "");

    if (!title.value.trim()) {
      setFieldError(title, "Judul karya wajib diisi.");
      bad(title);
    } else setFieldError(title, "");

    if (!description.value.trim()) {
      setFieldError(description, "Deskripsi wajib diisi.");
      bad(description);
    } else setFieldError(description, "");

    if (selectedCategories().length === 0) {
      setFieldError(category, "Pilih minimal satu kategori.");
      bad(category);
    } else if (selectedCategories().length > MAX_KATEGORI) {
      setFieldError(category, `Pilih maksimal ${MAX_KATEGORI} kategori.`);
      bad(category);
    } else setFieldError(category, "");

    if (firstBad) {
      firstBad.scrollIntoView({ behavior: "smooth", block: "center" });
      firstBad.focus({ preventScroll: true });
    }
    return ok;
  }

  [title, description].forEach((el) =>
    el.addEventListener("input", () => setFieldError(el, "")),
  );
  category.addEventListener("change", () => setFieldError(category, ""));

  /* ---------- kirim ---------- */
  // URL diambil dari Blade: <form data-url="{{ route('karya.store') }}">
  const UPLOAD_URL = form.dataset.url;
  const CSRF_TOKEN =
    document.querySelector('meta[name="csrf-token"]')?.content ?? "";

  function setProgress(pct) {
    progressFill.style.width = pct + "%";
    progressText.textContent = `Mengunggah… ${pct}%`;
  }

  function setStatus(type, msg) {
    formStatus.className = "status " + type;
    formStatus.textContent = msg;
    formStatus.hidden = false;
  }

  function setBusy(busy) {
    submitBtn.disabled = busy;
    submitLabel.textContent = busy ? "Mengunggah…" : "Unggah Karya";
    progressWrap.hidden = !busy;
    if (busy) setProgress(0);
  }

  function resetForm() {
    form.reset();
    clearFile();
    [title, description, category, youtubeInput].forEach((el) => setFieldError(el, ""));
  }

  function send(data) {
    return new Promise((resolve, reject) => {
      const xhr = new XMLHttpRequest();
      xhr.open("POST", UPLOAD_URL);
      xhr.setRequestHeader("Accept", "application/json");
      xhr.setRequestHeader("X-CSRF-TOKEN", CSRF_TOKEN);
      xhr.setRequestHeader("X-Requested-With", "XMLHttpRequest");
      xhr.upload.onprogress = (e) => {
        if (e.lengthComputable)
          setProgress(Math.round((e.loaded / e.total) * 100));
      };
      xhr.onload = () => {
        if (xhr.status >= 200 && xhr.status < 300) return resolve();
        let msg = "HTTP " + xhr.status;
        if (xhr.status === 419)
          msg = "Sesi habis. Muat ulang halaman lalu coba lagi.";
        if (xhr.status === 413)
          msg = "Ukuran data melebihi batas server.";
        try {
          msg = JSON.parse(xhr.responseText).message || msg;
        } catch (_) {}
        reject(new Error(msg));
      };
      xhr.onerror = () => reject(new Error("Tidak dapat terhubung ke server."));
      xhr.send(data);
    });
  }

  // Simulasi untuk demo bila belum ada backend
  function simulate() {
    return new Promise((resolve) => {
      let p = 0;
      const t = setInterval(() => {
        p = Math.min(100, p + 10 + Math.random() * 15);
        setProgress(Math.round(p));
        if (p >= 100) {
          clearInterval(t);
          setTimeout(resolve, 300);
        }
      }, 150);
    });
  }

  form.addEventListener("submit", async (e) => {
    e.preventDefault();
    formStatus.hidden = true;
    if (!validate()) return;

    const collaborators = $("collaborators")
      .value.split(",")
      .map((t) => t.trim())
      .filter(Boolean);
    const tools = $("tools")
      .value.split(",")
      .map((t) => t.trim())
      .filter(Boolean);
    const data = new FormData();
    if (currentFile) data.append("file", currentFile);
    else data.append("youtube_url", youtubeInput.value.trim());
    data.append("title", title.value.trim());
    data.append("description", description.value.trim());
    selectedCategories().forEach((id) => data.append("category[]", id));
    data.append("tools", JSON.stringify(tools));
    data.append("collaborators", JSON.stringify(collaborators));

    setBusy(true);
    try {
      const demo = location.protocol === "file:"; // dibuka langsung dari file → simulasi
      if (demo) await simulate();
      else await send(data);
      setStatus("ok", "Karya berhasil diunggah.");
      resetForm();
    } catch (err) {
      setStatus("fail", "Karya gagal diunggah: " + err.message);
    } finally {
      setBusy(false);
    }
  });

  /* ---------- menu hamburger ---------- */
  const menuToggle = $("menuToggle");
  const mainNav = $("mainNav");

  function setMenu(open) {
    mainNav.classList.toggle("open", open);
    menuToggle.classList.toggle("open", open);
    menuToggle.setAttribute("aria-expanded", String(open));
    menuToggle.setAttribute("aria-label", open ? "Tutup menu" : "Buka menu");
  }

  menuToggle.addEventListener("click", () =>
    setMenu(!mainNav.classList.contains("open")),
  );

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") setMenu(false);
  });
  document.addEventListener("click", (e) => {
    if (!e.target.closest(".site-header")) setMenu(false);
  });
  window.matchMedia("(min-width: 769px)").addEventListener("change", (e) => {
    if (e.matches) setMenu(false);
  });

  /* ---------- logout (placeholder) ---------- */
  document.querySelector(".btn-logout").addEventListener("click", () => {
    // window.location.href = '/logout';
  });
})();
