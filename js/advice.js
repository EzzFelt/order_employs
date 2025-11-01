async function getAdvice() {
    const fraseEl = document.getElementById("frase");
    fraseEl.innerHTML = "<p id=\"frase\"> <?= $lng['carregando'] ?> </p>";

    try {

        const res = await fetch("https://api.adviceslip.com/advice", { cache: "no-cache" });
        const data = await res.json();
        const englishText = data.slip.advice;


        const encodedText = encodeURIComponent(englishText);
        const translateRes = await fetch(`https://api.mymemory.translated.net/get?q=${encodedText}&langpair=en|pt`);
        const translatedData = await translateRes.json();
        const translatedText = translatedData.responseData.translatedText;


        fraseEl.innerText = `"${translatedText}"`;
    } catch (err) {
        fraseEl.innerText = "<?= $lng['login_erro'] ?>";
        console.error(err);
    }
}

document.getElementById("novaFrase").addEventListener("click", getAdvice);
getAdvice();
