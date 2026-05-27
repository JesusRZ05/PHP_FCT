import tkinter as tk
from tkinter import ttk, messagebox
import requests

API_BASE = "http://localhost/library-api/api"

def api_post(endpoint, data):
    """Enviar petición POST a la API"""
    try:
        response = requests.post(f"{API_BASE}/{endpoint}", json=data)
        return response.json()
    except requests.exceptions.ConnectionError:
        messagebox.showerror("Error", "No se puede conectar al servidor. ¿Está Apache activo?")
        return None

def api_get(endpoint, params=None):
    """Enviar petición GET a la API"""
    try:
        response = requests.get(f"{API_BASE}/{endpoint}", params=params)
        return response.json()
    except requests.exceptions.ConnectionError:
        messagebox.showerror("Error", "No se puede conectar al servidor. ¿Está Apache activo?")
        return None

def api_put(endpoint, data):
    """Enviar petición PUT a la API"""
    try:
        response = requests.put(f"{API_BASE}/{endpoint}", json=data)
        return response.json()
    except requests.exceptions.ConnectionError:
        messagebox.showerror("Error", "No se puede conectar al servidor. ¿Está Apache activo?")
        return None

def api_delete(endpoint, data):
    """Enviar petición DELETE a la API"""
    try:
        response = requests.delete(f"{API_BASE}/{endpoint}", json=data)
        return response.json()
    except requests.exceptions.ConnectionError:
        messagebox.showerror("Error", "No se puede conectar al servidor. ¿Está Apache activo?")
        return None

class LibraryApp:
    def __init__(self, root):
        self.root = root
        self.root.title("Sistema Gestión Bibliotecario")
        self.root.geometry("900x650")
        self.root.minsize(800, 550)
        
        self.current_user = None  # Almacena datos del usuario loggeado
        
        # Configurar estilos
        self.style = ttk.Style()
        self.style.theme_use("clam")
        self.style.configure("Title.TLabel", font=("Segoe UI", 18, "bold"))
        self.style.configure("Heading.TLabel", font=("Segoe UI", 14, "bold"))
        self.style.configure("Status.TLabel", font=("Segoe UI", 10))
        
        # Contenedor para todos los marcos
        self.container = tk.Frame(self.root)
        self.container.pack(fill="both", expand=True, padx=10, pady=10)
        
        # Mostrar la pantalla de login
        self.show_login()
    
    def clear_container(self):
        """Destruir todos los widgets en el contenedor"""
        for widget in self.container.winfo_children():
            widget.destroy()

    def show_login(self):
        self.clear_container()
        LoginFrame(self.container, self)

    def show_register(self):
        self.clear_container()
        RegisterFrame(self.container, self)

    def show_dashboard(self):
        self.clear_container()
        DashboardFrame(self.container, self)

class LoginFrame:
    def __init__(self, parent, app):
        self.parent = parent
        self.app = app
        
        # Centrar el marco
        frame = tk.Frame(parent)
        frame.place(relx=0.5, rely=0.4, anchor="center")
        
        tk.Label(frame, text="Sistema de Administración de Biblioteca", 
                font=("Segoe UI", 20, "bold")).pack(pady=(0, 20))
        
        tk.Label(frame, text="Inicio de sesión", font=("Segoe UI", 14)).pack(pady=(0, 15))
        
        tk.Label(frame, text="Nombre de usuario:").pack(anchor="w")
        self.username_entry = tk.Entry(frame, width=30, font=("Segoe UI", 11))
        self.username_entry.pack(pady=(2, 10))
        
        tk.Label(frame, text="Contraseña:").pack(anchor="w")
        self.password_entry = tk.Entry(frame, width=30, show="•", font=("Segoe UI", 11))
        self.password_entry.pack(pady=(2, 15))
        
        tk.Button(frame, text="Iniciar sesión", command=self.login, 
                 width=20, bg="#4CAF50", fg="white", font=("Segoe UI", 10, "bold"),
                 cursor="hand2").pack(pady=(0, 10))
        
        tk.Label(frame, text="¿No tienes una cuenta?", font=("Segoe UI", 9)).pack()
        tk.Button(frame, text="Regístrate", command=app.show_register,
                 bd=0, fg="blue", cursor="hand2", font=("Segoe UI", 9, "underline")
                ).pack()
        
        # La tecla enter activa el login
        self.username_entry.bind("<Return>", lambda e: self.password_entry.focus())
        self.password_entry.bind("<Return>", lambda e: self.login())
        self.username_entry.focus()

    def login(self):
        username = self.username_entry.get().strip()
        password = self.password_entry.get().strip()
        
        if not username or not password:
            messagebox.showwarning("Aviso", "Rellena todos los campos")
            return
        
        result = api_post("auth/login.php", {
            "username": username,
            "password": password
        })
        
        if result and "user" in result:
            self.app.current_user = result["user"]
            messagebox.showinfo("Sesión iniciada", f"¡Bienvenid@, {result['user']['full_name']}!")
            self.app.show_dashboard()
        elif result:
            msg = result.get("message", "Error al iniciar sesión")
            messagebox.showerror("Error", msg)

class RegisterFrame:
    def __init__(self, parent, app):
        self.parent = parent
        self.app = app
        
        frame = tk.Frame(parent)
        frame.place(relx=0.5, rely=0.4, anchor="center")
        
        tk.Label(frame, text="Crear cuenta", font=("Segoe UI", 16, "bold")).pack(pady=(0, 15))
        
        tk.Label(frame, text="Nombre completo:").pack(anchor="w")
        self.name_entry = tk.Entry(frame, width=30, font=("Segoe UI", 11))
        self.name_entry.pack(pady=(2, 8))
        
        tk.Label(frame, text="Nombre de usuario:").pack(anchor="w")
        self.username_entry = tk.Entry(frame, width=30, font=("Segoe UI", 11))
        self.username_entry.pack(pady=(2, 8))
        
        tk.Label(frame, text="Contraseña:").pack(anchor="w")
        self.password_entry = tk.Entry(frame, width=30, show="•", font=("Segoe UI", 11))
        self.password_entry.pack(pady=(2, 15))
        
        tk.Button(frame, text="Registrarse", command=self.register,
                 width=20, bg="#2196F3", fg="white", font=("Segoe UI", 10, "bold"),
                 cursor="hand2").pack(pady=(0, 10))
        
        tk.Label(frame, text="¿Ya tienes una cuenta?", font=("Segoe UI", 9)).pack()
        tk.Button(frame, text="Inicia sesión", command=app.show_login,
                 bd=0, fg="blue", cursor="hand2", font=("Segoe UI", 9, "underline")
                ).pack()
        
        # La tecla enter activa el registro
        self.name_entry.bind("<Return>", lambda e: self.username_entry.focus())
        self.username_entry.bind("<Return>", lambda e: self.password_entry.focus())
        self.password_entry.bind("<Return>", lambda e: self.register())
        self.name_entry.focus()

    def register(self):
        full_name = self.name_entry.get().strip()
        username = self.username_entry.get().strip()
        password = self.password_entry.get().strip()
        
        if not full_name or not username or not password:
            messagebox.showwarning("Aviso", "Rellena todos los campos")
            return
        
        result = api_post("auth/register.php", {
            "full_name": full_name,
            "username": username,
            "password": password,
            "role": "reader"
        })
        
        if result:
            msg = result.get("message", "")
            if "correctamente" in msg.lower():
                messagebox.showinfo("Cuenta registrada", msg)
                self.app.show_login()
            else:
                messagebox.showerror("Error", msg)

class DashboardFrame:
    def __init__(self, parent, app):
        self.parent = parent
        self.app = app
        self.search_var = tk.StringVar()
        
        # Barra superior
        top_bar = tk.Frame(parent, bg="#f0f0f0", height=50)
        top_bar.pack(fill="x", pady=(0, 10))
        top_bar.pack_propagate(False)
        
        user_info = f"{app.current_user['full_name']} ({app.current_user['role'].title()})"
        tk.Label(top_bar, text=f"Sesión iniciada como: {user_info}", 
                bg="#f0f0f0", font=("Segoe UI", 10)).pack(side="left", padx=10, pady=12)
        
        tk.Button(top_bar, text="Cerrar sesión", command=app.show_login,
                 bg="#f44336", fg="white", cursor="hand2",
                 font=("Segoe UI", 9)).pack(side="right", padx=10, pady=10)
        
        # Título
        tk.Label(parent, text="Catálogo de libros", font=("Segoe UI", 16, "bold")).pack(anchor="w", pady=(0, 5))
        
        # Barra de búsqueda
        search_frame = tk.Frame(parent)
        search_frame.pack(fill="x", pady=(0, 10))
        
        tk.Label(search_frame, text="Buscar libros:", font=("Segoe UI", 10)).pack(side="left", padx=(0, 5))
        search_entry = tk.Entry(search_frame, textvariable=self.search_var, 
                               width=40, font=("Segoe UI", 10))
        search_entry.pack(side="left", padx=(0, 5))
        tk.Button(search_frame, text="Buscar", command=self.load_books,
                 bg="#2196F3", fg="white", cursor="hand2").pack(side="left", padx=(0, 5))
        tk.Button(search_frame, text="Borrar", command=self.clear_search,
                 cursor="hand2").pack(side="left")
        
        # La tecla enter activa la búsqueda
        search_entry.bind("<Return>", lambda e: self.load_books())
        
        # Tabla de libros
        table_frame = tk.Frame(parent)
        table_frame.pack(fill="both", expand=True)
        
        columns = ("ID", "Título", "Autor", "Año", "Disponible")
        self.tree = ttk.Treeview(table_frame, columns=columns, show="headings", height=15)
        
        for col in columns:
            self.tree.heading(col, text=col)
            self.tree.column(col, width={
                "ID": 50, "Título": 280, "Autor": 200, 
                "Año": 70, "Disponible": 80
            }.get(col, 100))
        
        scrollbar = ttk.Scrollbar(table_frame, orient="vertical", command=self.tree.yview)
        self.tree.configure(yscrollcommand=scrollbar.set)
        
        self.tree.pack(side="left", fill="both", expand=True)
        scrollbar.pack(side="right", fill="y")
        
        # Marco de botones
        btn_frame = tk.Frame(parent)
        btn_frame.pack(fill="x", pady=10)
        
        tk.Button(btn_frame, text="Pedir prestado", command=self.loan_book,
                 bg="#4CAF50", fg="white", cursor="hand2", width=15,
                 font=("Segoe UI", 9, "bold")).pack(side="left", padx=5)
        
        tk.Button(btn_frame, text="Devolver un libro", command=self.return_book,
                 bg="#FF9800", fg="white", cursor="hand2", width=15,
                 font=("Segoe UI", 9, "bold")).pack(side="left", padx=5)
        
        if app.current_user["role"] == "librarian":
            tk.Button(btn_frame, text="Préstamos activos", command=self.view_active_loans,
                     bg="#9C27B0", fg="white", cursor="hand2", width=15,
                     font=("Segoe UI", 9, "bold")).pack(side="left", padx=5)
        
        tk.Button(btn_frame, text="Actualizar catálogo", command=self.load_books,
                 cursor="hand2").pack(side="right", padx=5)
        
        # Cargar los libros
        self.load_books()

    def load_books(self):
        """Carga los libros desde la API al treeview"""
        for item in self.tree.get_children():
            self.tree.delete(item)
        
        search_term = self.search_var.get().strip()
        params = {"search": search_term} if search_term else None
        
        books = api_get("books/list.php", params)
        
        if books is None:
            return
        
        if isinstance(books, list):
            for book in books:
                avail_display = "✅ Sí" if book["available"] == "yes" else "❌ No"
                self.tree.insert("", "end", values=(
                    book["id"], book["title"], book["author"],
                    book["year"], avail_display
                ))
        else:
            messagebox.showwarning("Aviso", books.get("message", "No se encontraron libros"))

    def clear_search(self):
        self.search_var.set("")
        self.load_books()

    def get_selected_book(self):
        """Coge desde el treeview el libro seleccionado"""
        selection = self.tree.selection()
        if not selection:
            messagebox.showwarning("Aviso", "Elige primero un libro")
            return None
        return self.tree.item(selection[0])["values"]

    def loan_book(self):
        """Registra un nuevo préstamo"""
        book = self.get_selected_book()
        if book is None:
            return
        
        book_id, title = book[0], book[1]
        available = book[4]
        
        if "No" in available:
            messagebox.showwarning("Aviso", f"'{title}' no está disponible")
            return
        
        confirm = messagebox.askyesno("Confirmar préstamo", f"Tomar prestado '{title}'?")
        if not confirm:
            return
        
        result = api_post("loans/create.php", {
            "user_id": self.app.current_user["id"],
            "book_id": book_id
        })
        
        if result:
            msg = result.get("message", "")
            if "correctamente" in msg.lower():
                messagebox.showinfo("Acción realizada", msg)
                self.load_books()
            else:
                messagebox.showerror("Error", msg)

    def return_book(self):
        """Devolver un libro - abre un diálogo para seleccionar un préstamo activo"""
        dialog = tk.Toplevel(self.parent)
        dialog.title("Devolver libros")
        dialog.geometry("500x400")
        dialog.transient(self.parent)
        dialog.grab_set()
        
        tk.Label(dialog, text="Tus préstamos activos", font=("Segoe UI", 14, "bold")).pack(pady=10)
        
        # Buscar los préstamos activos para este usuario
        loans = api_get("loans/active.php")
        
        if loans is None:
            dialog.destroy()
            return
        
        user_loans = [loan for loan in loans if loan["user_id"] == self.app.current_user["id"]] if isinstance(loans, list) else []
        
        if not user_loans:
            tk.Label(dialog, text="No tienes préstamos activos", font=("Segoe UI", 11)).pack(pady=20)
            tk.Button(dialog, text="Cerrar", command=dialog.destroy).pack()
            return
        
        # Listbox de préstamos
        frame = tk.Frame(dialog)
        frame.pack(fill="both", expand=True, padx=10, pady=10)
        
        tk.Label(frame, text="Seleccionar préstamo a devolver:", font=("Segoe UI", 10)).pack(anchor="w")
        
        listbox = tk.Listbox(frame, font=("Segoe UI", 10), height=8)
        listbox.pack(fill="both", expand=True, pady=5)
        
        for loan in user_loans:
            listbox.insert("end", f"[Préstamo: #{loan['loan_id']}] {loan['title']} por {loan['author']} (Prestado: {loan['loan_date']})")
        
        def do_return():
            selection = listbox.curselection()
            if not selection:
                messagebox.showwarning("Aviso", "Elige un préstamo")
                return
            
            loan = user_loans[selection[0]]
            result = api_put("loans/return.php", {"loan_id": loan["loan_id"]})
            
            if result:
                msg = result.get("message", "")
                if "correctamente" in msg.lower():
                    messagebox.showinfo("Operación exitosa", msg)
                    dialog.destroy()
                    self.load_books()
                else:
                    messagebox.showerror("Error", msg)
        
        tk.Button(dialog, text="Devolver libro seleccionado", command=do_return,
                 bg="#FF9800", fg="white", cursor="hand2", font=("Segoe UI", 10)
                ).pack(pady=5)

    def view_active_loans(self):
        """Bibliotecario: ver todos los préstamos activos"""
        dialog = tk.Toplevel(self.parent)
        dialog.title("Préstamos activos")
        dialog.geometry("700x450")
        dialog.transient(self.parent)
        dialog.grab_set()
        
        tk.Label(dialog, text="Todos los préstamos activos", font=("Segoe UI", 16, "bold")).pack(pady=10)
        
        # Tabla
        table_frame = tk.Frame(dialog)
        table_frame.pack(fill="both", expand=True, padx=10, pady=(0, 10))
        
        columns = ("ID", "Usuario", "Libro", "Autor", "Fecha")
        tree = ttk.Treeview(table_frame, columns=columns, show="headings", height=12)
        
        for col in columns:
            tree.heading(col, text=col)
        tree.column("ID", width=60)
        tree.column("Usuario", width=120)
        tree.column("Libro", width=220)
        tree.column("Autor", width=160)
        tree.column("Fecha", width=100)
        
        scrollbar = ttk.Scrollbar(table_frame, orient="vertical", command=tree.yview)
        tree.configure(yscrollcommand=scrollbar.set)
        
        tree.pack(side="left", fill="both", expand=True)
        scrollbar.pack(side="right", fill="y")
        
        # Cargar datos
        loans = api_get("loans/active.php")
        
        if loans and isinstance(loans, list):
            for loan in loans:
                tree.insert("", "end", values=(
                    loan["loan_id"], loan["full_name"],
                    loan["title"], loan["author"], loan["loan_date"]
                ))
        
        tk.Button(dialog, text="Cerrar", command=dialog.destroy,
                 bg="#9C27B0", fg="white", cursor="hand2", width=15,
                 font=("Segoe UI", 10)).pack(pady=10)

if __name__ == "__main__":
    root = tk.Tk()
    app = LibraryApp(root)
    root.mainloop()