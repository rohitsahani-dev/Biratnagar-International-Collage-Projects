interface Flyable {
    void fly();
}

class Bird implements Flyable {
    public void fly() {
        System.out.println("Bird is flying");
    }
}

class Animal {
    void eat() {
        System.out.println("Animal is eating");
    }
}

class Eagle extends Animal implements Flyable {
    public void fly() {
        System.out.println("Eagle is flying");
    }
}

public class Q4 {
    public static void main(String[] args) {
        Eagle e = new Eagle();
        e.eat();
        e.fly();
    }
}
