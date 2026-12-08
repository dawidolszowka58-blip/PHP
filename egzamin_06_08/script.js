function zmienSekcje(blok, sekcja) {
    document.getElementById("blok1").style.backgroundColor = "#FFAEA5";
    document.getElementById("blok2").style.backgroundColor = "#FFAEA5";
    document.getElementById("blok3").style.backgroundColor = "#FFAEA5";
    document.getElementById("sekcja1").style.display = "none";
    document.getElementById("sekcja2").style.display = "none";
    document.getElementById("sekcja3").style.display = "none";

    document.getElementById(blok).style.backgroundColor = "MistyRose";
    document.getElementById(sekcja).style.display = "block";
}