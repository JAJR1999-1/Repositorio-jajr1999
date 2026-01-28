from tkinter import *

root=Tk()

varOpcion=IntVar()

def imprimir():
    #print(varOpcion.get())
    if varOpcion.get()==1:
        etiqueta.config(text="has elegido masculino")
    elif varOpcion()==2:
        etiqueta.config(text="has elegido femenino")
    else:
        etiqueta.config(text="has elegido otros")

Label(root, text="Género:").pack()

Radiobutton(root, text="Masculino", variable=varOpcion, value=1, command=imprimir).pack()
Radiobutton(root, text="Femenino", variable=varOpcion, value=2, command=imprimir).pack()

etiqueta=Label(root)
etiqueta.pack()


root.mainloop()