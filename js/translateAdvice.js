async function getAdviceAndTranslate(lang) {
    const fraseElement = document.getElementById("frase");

    // Mostrar loading baseado na língua
    const loadingText = {
        'pt': 'Carregando...',
        'en': 'Loading...',
        'es': 'Cargando...'
    };

    fraseElement.innerText = loadingText[lang] || 'Carregando...';

    let adviceText = "";

    try {
        // Buscar conselho da API
        const adviceRes = await fetch("https://api.adviceslip.com/advice", {
            method: "GET",
            cache: "no-cache"
        });

        if (!adviceRes.ok) {
            throw new Error(`HTTP error! status: ${adviceRes.status}`);
        }

        const adviceData = await adviceRes.json();
        adviceText = adviceData.slip.advice;

        console.log("Conselho recebido:", adviceText);

        // Se for inglês, mostrar direto (não precisa traduzir)
        if (lang === "en") {
            fraseElement.innerText = `"${adviceText}"`;
            return;
        }

        // Traduzir para português (pt) ou espanhol (es)
        const translateUrl = `https://translate.googleapis.com/translate_a/single?client=gtx&sl=en&tl=${lang}&dt=t&q=${encodeURIComponent(adviceText)}`;

        const translateRes = await fetch(translateUrl);

        if (!translateRes.ok) {
            throw new Error(`Erro na tradução: ${translateRes.status}`);
        }

        const translateData = await translateRes.json();
        const translatedText = translateData[0][0][0];

        console.log("Tradução recebida:", translatedText);

        fraseElement.innerText = `"${translatedText}"`;

    } catch (error) {
        console.error("Erro detalhado:", error);

        // Mensagens de erro por idioma
        const errorMessages = {
            'pt': 'Não foi possível carregar a frase. Tente novamente.',
            'en': 'Could not load phrase. Try again.',
            'es': 'No se pudo cargar la frase. Intenta de nuevo.'
        };

        // Se pegou o conselho mas falhou na tradução, mostrar em inglês
        if (adviceText) {
            fraseElement.innerText = `"${adviceText}"`;
        } else {
            fraseElement.innerText = errorMessages[lang] || errorMessages['pt'];
        }
    }
}