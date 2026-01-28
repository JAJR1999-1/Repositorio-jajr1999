def divide():

    try:

        op1=(float(input("Introduce el primer numero: ")))
        op2=(float(input("Introduce el segundo numero: ")))

        print ("La división es: " + str(op1/op2))

    except ValueError:
        print ("El valor introducido es erróneo. Debes introducir números válidos.")
    except ZeroDivisionError:
        print ("No se puede dividir entre cero.")
    finally:
        print ("Cálculo finalizado")

divide() 