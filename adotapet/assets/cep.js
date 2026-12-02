document.getElementById("buscarCep").onclick = function() {
    let cep = document.getElementById("cep").value;
    cep = cep.replace("-", "");

    if (cep.length != 8) {
        alert("Digite um CEP válido!");
        return;
    }

    fetch("https://viacep.com.br/ws/" + cep + "/json/")
        .then(resposta => resposta.json())
        .then(dados => {
            if (dados.erro) {
                alert("CEP não encontrado!");
            } else {
                document.getElementById("cidade").value = dados.localidade;
                document.getElementById("uf").value = dados.uf;
            }
        })
        .catch(() => alert("Erro ao consultar o CEP."));
};