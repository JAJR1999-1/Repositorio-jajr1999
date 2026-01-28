def areaTriangulo(base,altura):
    """
    Calcula el área de un triángulo dado 

    >>> areaTriangulo(3,6)
    9.0

    >>> areaTriangulo(4,5)
    10.0

    >>> areaTriangulo(9,3)
    13.5

    """
    return (base*altura)/2

import doctest
doctest.testmod()