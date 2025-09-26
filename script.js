// Mostrar frase al pasar el mouse por las tarjetas
const cards = document.querySelectorAll(".card");
const quoteBox = document.getElementById("quote-box");

cards.forEach(card => {
  card.addEventListener("mouseenter", () => {
    const frase = card.getAttribute("data-quote");
    quoteBox.textContent = `"${frase}"`;
    quoteBox.style.opacity = "1";
  });

  card.addEventListener("mouseleave", () => {
    quoteBox.style.opacity = "0";
  });
});

// Botón para subir
const btnTop = document.getElementById("btnTop");

window.addEventListener("scroll", () => {
  if (window.scrollY > 200) {
    btnTop.style.display = "block";
  } else {
    btnTop.style.display = "none";
  }
});

btnTop.addEventListener("click", () => {
  window.scrollTo({ top: 0, behavior: "smooth" });
});
