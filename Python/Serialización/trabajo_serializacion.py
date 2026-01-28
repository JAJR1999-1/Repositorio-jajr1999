import pickle

fichero=open("Python/Serialización/lista_nombres", "rb")

lista=pickle.load(fichero)

print(lista)