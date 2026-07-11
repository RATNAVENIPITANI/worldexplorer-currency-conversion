function filterCountries() {
  const input = document.getElementById("searchBox").value.toLowerCase();
  const cards = document.getElementById("countryContainer").getElementsByClassName("card");

  Array.from(cards).forEach(card => {
    const title = card.querySelector("h2").innerText.toLowerCase();
    card.style.display = title.includes(input) ? "block" : "none";
  });
}
