const formulario=document.getElementById("form-contacto");
const campos=formulario.elements;
const correcciones=document.querySelectorAll(".correcciones");
function validar(event){
if (formulario.checkValidity()&& campos["contacto-mensaje"].value.trim()!=""){
    document.querySelectorAll(".correcciones").forEach(function (p){
        p.innerHTML="";
    });
}else{
    event.preventDefault();
    if(!campos["contacto-nombre"].checkValidity()){
        correcciones[0].innerHTML="Nombre no válido";
    }else{
        correcciones[0].innerHTML="";
    }
    if(!campos["contacto-apellidos"].checkValidity()){
        correcciones[1].innerHTML="Apellidos no válidos";
    }else{
        correcciones[1].innerHTML="";
    }
    if(!campos["contacto-telefono"].checkValidity()){
        correcciones[2].innerHTML="Deben ser 9 números";
    }else{
        correcciones[2].innerHTML="";
    }
    if(!campos["contacto-mail"].checkValidity()){
        correcciones[3].innerHTML="Introduce un email válido";
    }else{
        correcciones[3].innerHTML="";
    }
    if(campos["tipo"].value==""){
        correcciones[4].innerHTML="Seleccione un tipo de consulta";
    }else{
        correcciones[4].innerHTML="";
    }
    if(campos["contacto-mensaje"].value.trim()==""){
        correcciones[5].innerHTML="Debe contener un mensaje";
    }else{
        correcciones[5].innerHTML="";
    }
}
}
formulario.addEventListener("submit",validar);