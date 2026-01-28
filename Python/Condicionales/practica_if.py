print("Programa de evaluación de notas de alumnos")

nota_alumno=input("Introduce la nota del alumno: ")

def evaluacion (nota):
    valoracion="Aprobado"
    if nota >= 5:
        return "Aprobado"
    else:
        return "Suspenso"

print(evaluacion(int(nota_alumno)))