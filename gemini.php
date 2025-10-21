<?php
require_once 'classes/Gemini.php';
$corretor = new Gemini();
header('Content-Type: text/html; charset=UTF-8');

if($_SERVER['REQUEST_METHOD'] === 'POST')
{
    if(isset($_POST['skills']))
    {
        $prompt = "<skills>".$_POST['skills']."</skills><experience>".$_POST['experience']."</experience><education>".$_POST['education']."</education><objective>".$_POST['objective']."</objective><languages>".$_POST['languages']."</languages>";
        $prompt = $corretor->gerar_resposta("Gemini, corrija esse texto que está entre as tags para um formato de um curriculo profissional para uma vaga, para esse caso, faça algo muito simples, só pra testar se a API está funcionando, e mantendo as tags de cada sessão do jeito que estão escritas, alterando apenas o seu conteúdo:\n".$prompt);


        echo $prompt;
    }
}
?>
<script src="assets/js/loadLocal.js"></script>
<script>
const lista = ["skills", "experience", "education", "languages", "objective"]
lista.forEach(tag=>{
    salvarTextoPorTag(tag)
})
window.location.href = '/';
</script>