# anabella-
# sofia-
# iris-
import java.util.ArrayList;

class Mascota {
    int id;
    String nombre;
    int edad;

    public Mascota(int id, String nombre, int edad) {
        this.id = id;
        this.nombre = nombre;
        this.edad = edad;
    }
}

public class Main {
    public static void main(String[] args) {
        
        ArrayList<Mascota> tablaMascotas = new ArrayList<>();

        tablaMascotas.add(new Mascota(1, "Milo", 2));
        tablaMascotas.add(new Mascota(2, "Tuto", 10));
        tablaMascotas.add(new Mascota(3, "Wendy", 1));
        tablaMascotas.add(new Mascota(4, "Aurora", 1));
        System.out.println("¡Mascotas guardadas en el sistema!");

        System.out.println("\n--- MASCOTAS REGISTRADAS ---");
        for (Mascota m : tablaMascotas) {
            System.out.println(m.id + " - " + m.nombre + " (" + m.edad + " años)");
        }
   }
   
