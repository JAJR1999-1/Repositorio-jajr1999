print ("Asignaturas optativas año 2025")
print ("Asignaturas optativas: Informática gráfica - Pruebas de software - Usabilidad y accesibilidad")
opcion=input("Escribe la asignatura que quieres cursar: ")

asignatura=opcion.lower()

if asignatura in ("Informática gráfica", "Pruebas de software", "Usabilidad y accesibilidad"):
    print("Has seleccionado la asignatura: " + asignatura)

else:
    print("La asignatura escogida no está contemplada")