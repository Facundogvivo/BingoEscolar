setInterval(() => {
  fetch("contador.php")
    .then((res) => res.text())
    .then((data) => {
      document.getElementById("contador").innerText =
        data + " asientos disponibles";
    });
}, 3000);
function mostrarPalabra(palabra) {
  const miOracion = document.getElementsByTagName(palabra).value;
  const palabras = miOracion.split(" ");

  for (let i = 0; i < palabras.length; i++) {
    palabras[i] = palabras[i][0].toUpperCase() + palabras[i].substr(1);
  }

  document.getElementById(palabra).value = palabras.join(" ");
}
