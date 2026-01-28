def compruebaMail(mailUsuario):
    """
    La función compruebaMail evalúa un mail
    recibido en busca de la @. Si tiene una @
    es correcto, tiene más de una @ es incorrecto
    si la @ está al final es incorrecto

    >>> compruebaMail('juan@cursos.es')
    True
  
    >>> compruebaMail('juan@cursos.es')
    False

    >>> compruebaMail('juancursos.es')
    False

    >>> compruebaMail('juan@cursos@.es')
    False
    """
    arroba=mailUsuario.count('@')
    if(arroba!=1 or mailUsuario.rfind('@')==-1 or mailUsuario.rfind('@') == len(mailUsuario)-1):
        return True
    else:
        return False

import doctest
doctest.testmod()