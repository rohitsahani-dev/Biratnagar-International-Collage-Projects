interface Readable {
    void read();
}

interface Writable {
    void write();
}

class Book implements Readable, Writable {
    public void read() {
        System.out.println("Reading book");
    }

    public void write() {
        System.out.println("Writing book");
    }
}

public class Q11 {
    public static void main(String[] args) {
        Book b = new Book();
        b.read();
        b.write();
    }
}
