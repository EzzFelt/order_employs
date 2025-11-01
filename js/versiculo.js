async function carregarVersiculo() {
    const versiculoContainer = document.getElementById("versiculoContainer");
    const versiculoTexto = document.getElementById("versiculoTexto");


    versiculoContainer.style.display = "block";
    versiculoTexto.textContent = "Carregando versículo...";

    try {
        const response = await fetch("http://localhost/biblia_webservice/api/versiculo.php");

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const data = await response.json();


        versiculoTexto.textContent = `"${data.texto}" (${data.livro} ${data.capitulo}:${data.versiculo})`;
    } catch (error) {
        console.error("Erro ao carregar versículo:", error);
        versiculoTexto.textContent = "Erro ao carregar versículo. Tente novamente.";
    }
}
