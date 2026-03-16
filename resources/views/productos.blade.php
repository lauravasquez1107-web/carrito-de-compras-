
<h1>lista de productos</h1>

<div id="carrito">

</div>
@foreach($products as $product)
<ul>
    <li>{{ $product->name }} 
        <button onclick="agregarAlCarrito({{ $product }})">Añadir al carrito</button>
    </li>
</ul>
@endforeach
<script>
    let carrito = []1
 function agregarAlCarrito(product) {
  let posicion = carrito.findIndex(item => item.id === product.id);
    if (posicion !== -1) {
        carrito[posicion].cantidad += 1;
    } else {
        product.cantidad = 1;
        carrito.push(product);
 
      console.log(carrito)
}
function mostrarCarrito(){
    let divCarrito = document.getElementById('carrito');
    divCarrito.innerHTML = '';
carrito.map(item => {
    divCarrito.innerHTML += `<p>${item.name} - ${item.cantidad}</p>`

})}
}
</script>