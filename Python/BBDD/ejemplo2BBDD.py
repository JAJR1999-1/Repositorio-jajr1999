import sqlite3

miConexion = sqlite3.connect("GestionProductos")
miCursor = miConexion.cursor()

miCursor.execute("UPDATE GestionProductos SET PRECIO=35 WHERE NOMBRE_ARTICULO='pelota'")


miConexion.commit()

miConexion.close()