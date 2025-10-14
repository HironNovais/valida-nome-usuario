function validarFormulario(){

    let nome = document.getElementById('nome').value.trim();
    
    if(nome===""){
        alert("Preencha o campo nome");
        nome.focus();
        return false;
    }
    return true;
}