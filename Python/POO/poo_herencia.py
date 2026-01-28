class Vehiculos():
    def __init__(self, marca, modelo):
        self.marca = marca
        self.modelo = modelo
        self.enmarcha = False  # Quitamos los __ para que sea accesible
        self.acelera = False 
        self.frena = False
        self.cilindrada = 0

    def arrancar(self):
        self.enmarcha = True

    def acelerar(self):
        self.acelera = True
        self.frena = False

    def frenar(self):
        self.frena = True
        self.acelera = False

    def estado(self):
        print("Marca: ", self.marca, 
              "\nModelo: ", self.modelo, 
              "\nEn marcha: ", self.enmarcha, 
              "\nAcelerando: ", self.acelera, 
              "\nFrenando: ", self.frena)
              
class Furgoneta(Vehiculos):
    def carga(self, cargar):
        self.cargado = cargar
        if self.cargado:
            return "La furgoneta está cargada"
        else:
            return "La furgoneta no está cargada"

class Moto(Vehiculos):
    hcaballito = ""
    
    def caballito(self):
        self.hcaballito = "Voy haciendo el caballito"

    def estado(self):
        print("Marca: ", self.marca, 
              "\nModelo: ", self.modelo, 
              "\nEn marcha: ", self.enmarcha, 
              "\nAcelerando: ", self.acelera, 
              "\nFrenando: ", self.frena,
              "\n", self.hcaballito)

class VElectricos(Vehiculos):
    # Añadimos marca y modelo para que pueda recibirlos
    def __init__(self, marca, modelo):
        super().__init__(marca, modelo)
        self.autonomia = 100

    def cargarEnergia(self):
        self.cargando = True

# En herencia múltiple, si VElectricos ya hereda de Vehiculos, 
# no es estrictamente necesario poner ambos, pero se puede dejar.
class BicicletaElectrica(VElectricos, Vehiculos):
    pass

# Ahora esto funcionará correctamente
miBici = BicicletaElectrica("Orbea", "H50")
miBici.estado()
print(f"Autonomía: {miBici.autonomia}")

class BicicletaElectrica(VElectricos, Vehiculos):
    pass

miBici = BicicletaElectrica("Orbea", "H50")