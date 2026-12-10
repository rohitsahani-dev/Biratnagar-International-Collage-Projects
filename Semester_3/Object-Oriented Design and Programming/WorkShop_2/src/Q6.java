class Vehicle {
    void start() {
        System.out.println("Vehicle started");
    }
}

class Car extends Vehicle {
    void start() {
        super.start();
        System.out.println("Car started");
    }
}

public class Q6 {
    public static void main(String[] args) {
        Car c = new Car();
        c.start();
    }
}
