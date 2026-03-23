const menuItems = document.querySelectorAll('.tab-menu__item');
let previousSelectedItem = menuItems[0];
menuItems.forEach(item => {
    item.addEventListener('click', () => {

        previousSelectedItem.classList.remove('tab-menu__active')
        previousSelectedItem = item;
        item.classList.add('tab-menu__active')
    })
})



const certificadosButton = document.getElementById("certificados");
const modalCertificados = document.getElementById("modalCertificados");
const closeModalCertificados = document.getElementById("closeModalCertificados");


certificadosButton.addEventListener("click", function() {
  modalCertificados.style.display = "flex"; 
});


closeModalCertificados.addEventListener("click", function() {
  modalCertificados.style.display = "none"; 
});


window.addEventListener("click", function(event) {
  if (event.target === modalCertificados) {
    modalCertificados.style.display = "none"; 
  }
});


const serviciosButton = document.getElementById("servicios");
const modalServicios = document.getElementById("modalServicios");
const closeModalServicios = document.getElementById("closeModalServicios");


serviciosButton.addEventListener("click", function() {
  modalServicios.style.display = "flex"; 
});


closeModalServicios.addEventListener("click", function() {
  modalServicios.style.display = "none"; 
});


window.addEventListener("click", function(event) {
  if (event.target === modalServicios) {
    modalServicios.style.display = "none"; 
  }
});


const clientesButton = document.getElementById("clientes");
const modalClientes = document.getElementById("modalClientes");
const closeModalClientes = document.getElementById("closeModalClientes");


clientesButton.addEventListener("click", function() {
  modalClientes.style.display = "flex"; 
});


closeModalClientes.addEventListener("click", function() {
  modalClientes.style.display = "none"; 
});


window.addEventListener("click", function(event) {
  if (event.target === modalClientes) {
    modalClientes.style.display = "none"; 
  }
});








