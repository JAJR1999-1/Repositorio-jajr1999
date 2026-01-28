from tkinter import * 

root=Tk()

miFrame=Frame(root, width=500, height=400)

miFrame.pack()

#miImagen=PhotoImage(file="mouse.gif") Para introducir una imagen en el gráfico que estamos creando

#Label(miFrame, text="Hola alumnos de Python", fg="red", font=("Comic Sans MS", 18), image=miImagen).place(x=100, y=200)

Label(miFrame, text="Hola alumnos de Python", fg="red", font=("Comic Sans MS", 18)).place(x=100, y=200)


root.mainloop()