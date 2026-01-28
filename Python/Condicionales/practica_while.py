edad=int(input("Ingrese su edad: "))

while edad < 5 or edad > 100:
    print("Has introducido una edad negativa. Intente de nuevo.")
    edad=int(input("Ingrese su edad: "))

print("Gracias por colaborar. Puedes pasar")
print("Edad del aspirante " + str(edad))