function mostrarOpciones() {
    let categoria = document.getElementById("categoria").value;
    let opciones = document.getElementById("opciones");

    let contenido = "";

    if (categoria === "empanadas") /*Si se elije empanadas muestra el contenido:*/
        {
        contenido = `
            <h3>Empanadas</h3>
            <ul>
                <li>Pino - $2.500</li>
                <li>Chaparra - $2.500</li>
                <li>Napolitana - $2.500</li>
                <li>Jamon Queso - $2.500</li>
                <li>Queso - $2.500</li>
            </ul>
        `;
        }

    if (categoria === "bebidas") /*Si se elije bebidas muestra el contenido:*/
        {
        contenido = `
            <h3>Bebidas</h3>
            <ul>
                <li>Bebidas - $1.500</li>
                <li>Jugo Natural - $1.800</li>
                <li>Agua Mineral - $1.000</li>
            </ul>
        `;
        }

    if (categoria === "postres") /*Si se elije postres muestra el contenido:*/
        {
        contenido = `
            <h3>Postres</h3>
            <ul>
                <li>Torta de Chocolate - $1.500</li>
                <li>Torta Casera - $2.000</li>
                <li>Helado - $1.800</li>
            </ul>
        `;
        }

    opciones.innerHTML = contenido;
}