// ===== MODAL NAVBAR MOBILE =====

// Se asegura de que los iconos Lucide se activen
if (window.lucide) {
  lucide.createIcons();
}

window.openModalNavbarMobile = function (type) {
  const modal = document.getElementById("modalNavbarMobile");
  const modalTitle = document.getElementById("modalNavbarMobileTitle");
  const modalList = document.getElementById("modalNavbarMobileList");

  if (!modal || !modalTitle || !modalList) {
    console.error("❌ Modal del navbar móvil no encontrado en el DOM.");
    return;
  }

  if (type === "servicios") {
    modalTitle.textContent = "Servicios";
    modalList.innerHTML = `
      <li><a href="https://cumbrecolombia.com/Examenes.html">Exámenes Médicos</a></li>
      <li><a href="https://cumbrecolombia.com/Alturas.html">Curso en Alturas</a></li>
      <li><a href="https://cumbrecolombia.com/Confinados.html">Espacios Confinados</a></li>
      <li><a href="https://cumbrecolombia.com/Equipos.html">Inspección y Venta de Equipos</a></li>
      <li><a href="https://cumbrecolombia.com/Anclajes.html">Anclajes y Líneas de Vida</a></li>
      <li><a href="https://cumbrecolombia.com/bienestar.html">Bienestar Empresarial</a></li>
    `;
  }

  if (type === "clientes") {
    modalTitle.textContent = "Clientes";
    modalList.innerHTML = `
      <li><a href="contacto">Contáctanos</a></li>
      <li><a href="Portafolio">Portafolio</a></li>
      <li><a href="https://docs.google.com/forms/d/e/1FAIpQLScce5Sr5mWXwekRDEHUGjEtof5P-Yh8yrkWXt3j7xrW0o0bhw/viewform">Sube tu cuenta de cobro</a></li>
      <li><a href="https://docs.google.com/forms/d/e/1FAIpQLSeoJrMwyHj_rXohpPPCe_lMvNyx95A32FkRqd5uKJv9wWxmvg/viewform">Encuesta de Satisfacción</a></li>
      <li><a href="pqryf">PQRSyF</a></li>
        <li><a href="dotaciones">Comprar dotación</a></li>
        <li><a href="documentos.php?empresa=ips-cumbre"> Normativa IPS CUMBRE</a></li>
          <li><a href="documentos.php?empresa=cumbre-colombia"> Normativa CUMBRE COLOMBIA</a></li>
            <li><a href="documentos.php?empresa=alturas-cumbre">Normativa ALTURAS CUMBRE</a></li>
              <li><a href="documentos.php?empresa=caribe-cumbre">Normativa CARIBE CUMBRE</a></li>
              <li><a href="documentos.php?empresa=alturas-protection"> Normativa PROTECTION SYSTEM</a></li>
    `;
  }

  modal.classList.add("active");
};

window.closeModalNavbarMobile = function () {
  const modal = document.getElementById("modalNavbarMobile");
  if (!modal) return;
  modal.classList.remove("active");
};





document.addEventListener("DOMContentLoaded", function () {

  fetch("header.html")
    .then(res => res.text())
    .then(html => {
      document.getElementById("header-placeholder").innerHTML = html;

      // Esperar a que el header renderice en el DOM
      setTimeout(() => {
        const page = window.location.pathname.toLowerCase();
        const logo = document.getElementById("logo");

        console.log("Página detectada:", page);
        console.log("Logo detectado:", logo);

        if (!logo) {
          console.warn("⚠️ El logo no se encontró en el DOM.");
          return;
        }

        if (page.includes("examenes")) {
          logo.src = "images/Logo-ips.webp";
        } else {
          logo.src = "images/logob.webp";
        }

        if (window.lucide) lucide.createIcons();

      }, 150); // ← tiempo para permitir que el header se monte
    })
    .catch(err => console.error("Error cargando header:", err));
});

