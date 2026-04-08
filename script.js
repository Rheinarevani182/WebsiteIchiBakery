// =======================
// SLIDER AUTO (BANNER)
// =======================
let slideIndex = 0;
const slides = document.querySelectorAll(".slide");

function showSlide() {
  if (slides.length === 0) return;

  // hapus semua active
  slides.forEach(slide => slide.classList.remove("active"));

  // tambah index
  slideIndex++;

  // reset kalau lebih
  if (slideIndex >= slides.length) {
    slideIndex = 0;
  }

  // tampilkan slide aktif
  slides[slideIndex].classList.add("active");
}

// jalankan slider hanya jika ada slide
if (slides.length > 0) {
  setInterval(showSlide, 3000);
}


// =======================
// ANIMASI CARD (FADE UP)
// =======================
const cards = document.querySelectorAll(".card");

function revealCards() {
  if (cards.length === 0) return;

  cards.forEach((card, i) => {
    setTimeout(() => {
      card.style.opacity = "1";
      card.style.transform = "translateY(0)";
    }, i * 100);
  });
}

// set kondisi awal
cards.forEach(card => {
  card.style.opacity = "0";
  card.style.transform = "translateY(20px)";
  card.style.transition = "all 0.5s ease";
});

// trigger saat halaman load
window.addEventListener("load", revealCards);