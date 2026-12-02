# Actividad 10 - Ampirespuestas

## 1. ¿Qué diferencia hay entre una clase y un objeto? Pon un ejemplo del proyecto.

Una clase define qué datos y métodos tendrá un cliente; un objeto es un cliente concreto creado a partir de esa clase. En el proyecto, `Client` es la clase y el cliente de Andrés (Ampeter) es un objeto con sus propios datos.

## 2. ¿Por qué las propiedades son privadas si después necesitas getters para leerlas?

Para evitar que otras partes del programa accedan a las propiedades o las cambien directamente. Los getters permiten leerlas de una manera controlada y dejan en la clase la decisión de cómo devolver cada dato.

## 3. ¿Qué pasa si haces `new Client('Aina')` y por qué con un array eso no pasaba?

PHP lanza un `ArgumentCountError` porque faltan los apellidos y el correo, que son argumentos obligatorios del constructor. Un array no exige claves concretas: podías crearlo solo con el nombre y el problema aparecería más adelante.

## 4. ¿Por qué `fromArray()` es estático y `fullName()` no lo es?

`fromArray()` crea un objeto nuevo a partir de una fila, así que se llama desde la clase sin necesitar un cliente previo. `fullName()` utiliza el nombre y los apellidos de un cliente que ya existe, por eso se llama sobre ese objeto.

## 5. ¿Por qué no ha hecho falta cambiar `saveClientCsv()` y `saveClientJson()`?

Porque esas funciones siguen recibiendo arrays, igual que antes. Ahora `saveClient()` convierte el objeto con `toArray()` justo antes de enviarlo a la función que guarda el formato elegido.

## 6. ¿Cuál de los tres problemas de los arrays te habría ahorrado más tiempo este trimestre? ¿Por qué?

Tener que acordarme del orden de las claves y que nombres tenían cada una a la hora de utilizarlas, ahora te sale como un autocompletado para ver cuales tienes que poner, y si pones la flecha '->' te salen las funciones que tiene y puedes ver los getters sin tener que saber como se llama la propiedad.