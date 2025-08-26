(function () {
  console.log("[QR] functions.js cargado");

  const $ = (id) => document.getElementById(id);

  function setLoading(on) {
    const btn = $("generateBtn");
    const spinner = $("spinner");
    if (!btn) return;
    btn.disabled = !!on;
    if (spinner) spinner.classList.toggle("hidden", !on);
  }

  function validateUrl(value) {
    return /^https?:\/\//i.test(value || "");
  }

  async function handleGenerate() {
    const urlInput = $("urlTo");
    const imgInput = $("image");
    const fgInput = $("qr-color"); // <-- IDs del HTML
    const bgInput = $("bg-color");
    const result = $("result");
    const urlErr = $("url-error");

    if (!urlInput || !result) {
      console.error("[QR] Faltan elementos en el DOM");
      return;
    }

    const urlTo = (urlInput.value || "").trim();
    const valid = validateUrl(urlTo);
    urlErr && urlErr.classList.toggle("hidden", valid);
    if (!valid) {
      console.warn("[QR] URL inválida");
      return;
    }

    const fd = new FormData();
    fd.append("urlTo", urlTo);
    if (imgInput && imgInput.files && imgInput.files[0]) {
      fd.append("image", imgInput.files[0]);
    }
    // Estos nombres los espera el PHP:
    fd.append("hs-color-input-1", fgInput ? fgInput.value : "#000000");
    fd.append("hs-color-input-2", bgInput ? bgInput.value : "#ffffff");

    try {
      setLoading(true);
      console.log("[QR] Enviando POST a qr.php…");
      const resp = await fetch("qr.php", { method: "POST", body: fd });
      const data = await resp.json().catch(() => ({}));

      console.log("[QR] Respuesta", resp.status, data);

      if (!resp.ok || !data.ok) {
        throw new Error((data && data.error) || "Error generando el QR");
      }

      result.style.opacity = 0;
      result.innerHTML = `
        <div class="inline-block bg-white p-4 rounded-xl shadow">
          <img src="${data.dataUri}" alt="QR Code" class="mx-auto max-w-full h-auto rounded"/>
          <a download="qr.png" href="${data.dataUri}"
             class="mt-3 inline-block text-sm bg-gray-800 text-white px-3 py-2 rounded hover:bg-gray-900">
             Descargar PNG
          </a>
        </div>
      `;
      fadeIn(result);
    } catch (e) {
      console.error("[QR] Error", e);
      result.innerHTML = `<p class="text-red-600 font-medium">${
        e.message || e
      }</p>`;
    } finally {
      setLoading(false);
      // Re-habilitar si la URL sigue siendo válida
      const btn = $("generateBtn");
      if (btn) btn.disabled = !validateUrl(($("urlTo") || {}).value);
    }
  }

  function fadeIn(el) {
    let opacity = 0;
    el.style.opacity = 0;
    const t = setInterval(() => {
      opacity += 0.08;
      el.style.opacity = opacity >= 1 ? 1 : opacity;
      if (opacity >= 1) clearInterval(t);
    }, 30);
  }

  // Bind al cargar el DOM
  window.addEventListener("DOMContentLoaded", () => {
    console.log("[QR] DOM listo");
    const btn = $("generateBtn");
    const url = $("urlTo");
    const preview = $("imagePreview");
    const previewImg = preview ? preview.querySelector("img") : null;
    const imgInput = $("image");

    if (btn) btn.addEventListener("click", handleGenerate);

    // Activar/desactivar botón según URL
    if (url && btn) {
      const sync = () => (btn.disabled = !validateUrl(url.value));
      url.addEventListener("input", sync);
      sync();
    }

    // Preview de imagen
    if (imgInput && preview && previewImg) {
      imgInput.addEventListener("change", () => {
        const f = imgInput.files && imgInput.files[0];
        if (!f) return preview.classList.add("hidden");
        const u = URL.createObjectURL(f);
        previewImg.src = u;
        preview.classList.remove("hidden");
      });
    }
  });
})();
