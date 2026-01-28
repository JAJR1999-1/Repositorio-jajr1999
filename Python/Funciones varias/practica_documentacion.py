from modulos import funciones_matematicas

class Areas:
    """Clase que contiene métodos para calcular áreas de figuras geométricas"""

    def areaCuadrado(lado):
        """Calcula el área de un cuadrado
        elevando al cuadrado el lado pasado por parámetro"""
        return "El área del cuadrado es: " + str(lado * lado)

    def areaTriangulo(base, altura):
        """Calcula el área de un triángulo
        multiplicando base por altura y dividiendo entre dos"""
        return "El área del triángulo es: " + str((base * altura) / 2)

help(funciones_matematicas)