function saltarPagina() 
{
    const pagina = document.getElementById('menuNavegacion').value;

    if (pagina !== "") 
    {
        window.location.href = pagina;
    }
}