abstract class Shape {
    abstract double area();
}

class Circle extends Shape {
    double area() {
        return 3.14 * 5 * 5;
    }
}

class Rectangle extends Shape {
    double area() {
        return 10 * 5;
    }
}

public class Q7 {
    public static void main(String[] args) {
        Circle c = new Circle();
        Rectangle r = new Rectangle();
        System.out.println("Circle Area: " + c.area());
        System.out.println("Rectangle Area: " + r.area());
    }
}
