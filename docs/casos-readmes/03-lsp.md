# Caso 3 - LSP (Liskov Substitution Principle)

## Problema

`AnimalSinPeso extends Animal` rompía tres contratos heredados:

1. `agregarRegistroPeso()` lanzaba `LogicException` siempre.
2. `calcularGananciaDiariaPromedio()` retornaba `null` siempre (el padre solo lo retorna si hay < 2 registros).
3. `calcularIndiceCondicionCorporal()` retornaba `-1.0`, fuera del rango válido `[1.0, 9.0]`.

Cualquier código que dependiera de la referencia `Animal` y llamara `agregarRegistroPeso()` explotaba en runtime cuando el objeto era `AnimalSinPeso`.

## Solución aplicada

Se **reemplazó herencia por composición + interfaz segregada**:

- `AnimalBase` (abstracta): datos comunes, sin contrato de pesaje.
- `Pesable` (interfaz): capacidad opcional de tener registros de peso.
- `AnimalConPeso extends AnimalBase implements Pesable`: cumple el contrato completo.
- `AnimalSinPesoInicial extends AnimalBase`: **no implementa Pesable**, así el sistema de tipos prohíbe llamarle `agregarRegistroPeso()`.

El controlador ahora tipa `Pesable $animal` en lugar de `Animal $animal`. Es **imposible** pasarle un animal sin peso inicial. La transición se hace con `promoverAConPeso(float)`, que devuelve una nueva instancia `AnimalConPeso`.

## Beneficio

- No hay `instanceof` en el código cliente.
- Los tests del controlador pasan con cualquier `Pesable`, sin sorpresas en runtime.
- El nombre del tipo describe la capacidad, no la jerarquía biológica.
