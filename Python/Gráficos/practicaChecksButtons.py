from tkinter import *
from PIL import ImageTk, Image
import os

# 1. Obtener la ruta de la carpeta donde está este script
directorio_actual = os.path.dirname(__file__)

# 2. Unir esa carpeta con el nombre de la imagen
ruta_imagen = os.path.join(directorio_actual, "imagen_avion.jpg")

root = Tk()
root.title("Ejemplo")

playa=IntVar()
montagna=IntVar()
turismorural=IntVar()

def opcionesViaje():
    opcionEscogida=""
    if(playa.get()==1):
        opcionEscogida+="playa"
    if(montagna.get()==1):
        opcionEscogida+="montaña"
    if(turismorural.get()==1):
        opcionEscogida+="turismorural"
    
    textoFinal.config(text=opcionEscogida)
    

# 3. Usar la ruta completa para abrir la imagen
imagen_aux = Image.open(ruta_imagen)
foto = ImageTk.PhotoImage(imagen_aux)

Label(root, image=foto).pack()

frame=Frame(root)
frame.pack()

Label(frame, text="Elige destinos", width=50).pack()

Checkbutton(root, text="Playa", variable=playa, onvalue=1, offvalue=0, command=opcionesViaje).pack()
Checkbutton(root, text="Montaña", variable=montagna, onvalue=1, offvalue=0, command=opcionesViaje).pack()
Checkbutton(root, text="Turismo rural", variable=turismorural, onvalue=1, offvalue=0, command=opcionesViaje).pack()

textoFinal=Label(frame)
textoFinal.pack()

root.mainloop()