class Person {
    void displayInfo() {
        System.out.println("Person Information");
    }
}

class Employee extends Person {
    void displayRole() {
        System.out.println("Role: Employee");
    }
}

class Manager extends Employee {
    void displayDepartment() {
        System.out.println("Department: Management");
    }
}

public class Q2 {
    public static void main(String[] args) {
        Manager m = new Manager();
        m.displayInfo();
        m.displayRole();
        m.displayDepartment();
    }
}
