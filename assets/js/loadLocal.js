// Nome da chave que usaremos no localStorage (A base do funcionamento)
const STORAGE_KEY = ['name', 'email', 'phone', 'address', 'objective', 'experience', 'education', 'skills', 'languages'];

// Pega a referência para o nosso elemento de texto

// ===================================================
// 2. LÓGICA DE CARREGAMENTO (Executada ao abrir a página)
// ===================================================
function carregarTexto() {
    let refe;
    

    for (let i = 0; i<STORAGE_KEY.length;i++)
    {
        refe = document.getElementsByName(STORAGE_KEY[i])
        if (localStorage.getItem(STORAGE_KEY[i]))
        {
            for(let j = 0; j < refe.length; j++)
            {
                refe[j].value = localStorage.getItem(STORAGE_KEY[i])
            }
            console.log('Conteúdo carregado do LocalStorage')
        }
        else
        {
            console.log('Nenhum rascunho salvo encontrado')
        }
    }
}



// ===================================================
// 3. LÓGICA DE SALVAMENTO (Executada a cada digitação)
// ===================================================
function salvarTextoAutomaticamente(nome) {
    // Pega o valor atual do textarea
    const textoAtual = document.getElementById(nome).value;
    
    // Salva o valor no localStorage
    localStorage.setItem(nome, textoAtual);
    
    // Opcional: feedback no console
    console.log('Conteúdo salvo automaticamente no LocalStorage.');
}

function salvarTextoPorTag(tag)
{
    console.log("entrou nas tags")
    // Pega o valor atual do textarea
    const textoAtual = document.getElementsByTagName(tag).item(0).textContent;
    
    // Salva o valor no localStorage
    localStorage.setItem(tag, textoAtual);
    
    // Opcional: feedback no console
    console.log('Conteúdo salvo automaticamente no LocalStorage.');
}

// Adiciona um "ouvinte de evento" ao textarea
// O evento 'input' dispara a cada vez que o conteúdo muda (digitar, colar, etc.)

// Chama a função de carregamento assim que o script é executado
function eventos()
{
    STORAGE_KEY.forEach(element => {
        document.getElementById(element).addEventListener('input', ()=>{salvarTextoAutomaticamente(element)})
    });
}