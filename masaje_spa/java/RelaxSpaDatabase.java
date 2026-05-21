// Clase Java para manejar operaciones de base de datos para Relax Spa
// Esta clase se puede usar para integración con un backend en Java

package com.relaxspa.db;

import java.time.LocalDateTime;
import java.util.List;
import java.util.HashMap;
import java.util.Map;

public class RegistroCita {
    private String id;
    private String nombre;
    private String correo;
    private String telefono;
    private String servicio;
    private String fechaCita;
    private String horaCita;
    private String comentarios;
    private LocalDateTime fechaRegistro;
    private String ip;

    // Constructor
    public RegistroCita(String nombre, String correo, String telefono, 
                       String servicio, String fechaCita, String horaCita, 
                       String comentarios) {
        this.id = generarId();
        this.nombre = nombre;
        this.correo = correo;
        this.telefono = telefono;
        this.servicio = servicio;
        this.fechaCita = fechaCita;
        this.horaCita = horaCita;
        this.comentarios = comentarios;
        this.fechaRegistro = LocalDateTime.now();
    }

    // Métodos getter y setter
    public String getId() {
        return id;
    }

    public String getNombre() {
        return nombre;
    }

    public void setNombre(String nombre) {
        this.nombre = nombre;
    }

    public String getCorreo() {
        return correo;
    }

    public void setCorreo(String correo) {
        this.correo = correo;
    }

    public String getTelefono() {
        return telefono;
    }

    public void setTelefono(String telefono) {
        this.telefono = telefono;
    }

    public String getServicio() {
        return servicio;
    }

    public void setServicio(String servicio) {
        this.servicio = servicio;
    }

    public String getFechaCita() {
        return fechaCita;
    }

    public void setFechaCita(String fechaCita) {
        this.fechaCita = fechaCita;
    }

    public String getHoraCita() {
        return horaCita;
    }

    public void setHoraCita(String horaCita) {
        this.horaCita = horaCita;
    }

    public String getComentarios() {
        return comentarios;
    }

    public void setComentarios(String comentarios) {
        this.comentarios = comentarios;
    }

    public LocalDateTime getFechaRegistro() {
        return fechaRegistro;
    }

    public String getIp() {
        return ip;
    }

    public void setIp(String ip) {
        this.ip = ip;
    }

    // Método para validar el correo electrónico
    public static boolean validarCorreo(String correo) {
        String regex = "^[A-Za-z0-9+_.-]+@(.+)$";
        return correo.matches(regex);
    }

    // Método para validar el teléfono
    public static boolean validarTelefono(String telefono) {
        String regex = "^[\\+]?[(]?[0-9]{3}[)]?[-\\s\\.]?[0-9]{3}[-\\s\\.]?[0-9]{4,6}$";
        return telefono.replaceAll("\\s", "").matches(regex);
    }

    // Método para generar ID único
    private String generarId() {
        return "CITA" + System.currentTimeMillis();
    }

    // Método para convertir a HashMap (útil para JSON)
    public Map<String, Object> toMap() {
        Map<String, Object> map = new HashMap<>();
        map.put("id", id);
        map.put("nombre", nombre);
        map.put("correo", correo);
        map.put("telefono", telefono);
        map.put("servicio", servicio);
        map.put("fechaCita", fechaCita);
        map.put("horaCita", horaCita);
        map.put("comentarios", comentarios);
        map.put("fechaRegistro", fechaRegistro.toString());
        map.put("ip", ip);
        return map;
    }

    @Override
    public String toString() {
        return "RegistroCita{" +
                "id='" + id + '\'' +
                ", nombre='" + nombre + '\'' +
                ", correo='" + correo + '\'' +
                ", telefono='" + telefono + '\'' +
                ", servicio='" + servicio + '\'' +
                ", fechaCita='" + fechaCita + '\'' +
                ", horaCita='" + horaCita + '\'' +
                ", comentarios='" + comentarios + '\'' +
                ", fechaRegistro=" + fechaRegistro +
                ", ip='" + ip + '\'' +
                '}';
    }
}

// Clase para manejar operaciones de contacto
class Contacto {
    private String id;
    private String nombre;
    private String correo;
    private String telefono;
    private String asunto;
    private String mensaje;
    private LocalDateTime fechaEnvio;
    private String ip;

    // Constructor
    public Contacto(String nombre, String correo, String telefono, 
                   String asunto, String mensaje) {
        this.id = generarId();
        this.nombre = nombre;
        this.correo = correo;
        this.telefono = telefono;
        this.asunto = asunto;
        this.mensaje = mensaje;
        this.fechaEnvio = LocalDateTime.now();
    }

    // Métodos getter y setter
    public String getId() { return id; }
    public String getNombre() { return nombre; }
    public String getCorreo() { return correo; }
    public String getTelefono() { return telefono; }
    public String getAsunto() { return asunto; }
    public String getMensaje() { return mensaje; }
    public LocalDateTime getFechaEnvio() { return fechaEnvio; }
    public String getIp() { return ip; }

    public void setIp(String ip) { this.ip = ip; }

    private String generarId() {
        return "MSG" + System.currentTimeMillis();
    }

    public Map<String, Object> toMap() {
        Map<String, Object> map = new HashMap<>();
        map.put("id", id);
        map.put("nombre", nombre);
        map.put("correo", correo);
        map.put("telefono", telefono);
        map.put("asunto", asunto);
        map.put("mensaje", mensaje);
        map.put("fechaEnvio", fechaEnvio.toString());
        map.put("ip", ip);
        return map;
    }
}

// Clase para gestionar los servicios ofrecidos
class Servicio {
    private String id;
    private String nombre;
    private String descripcion;
    private double precio;
    private int duracionMinutos;

    public Servicio(String nombre, String descripcion, double precio, int duracionMinutos) {
        this.id = generarId();
        this.nombre = nombre;
        this.descripcion = descripcion;
        this.precio = precio;
        this.duracionMinutos = duracionMinutos;
    }

    public String getId() { return id; }
    public String getNombre() { return nombre; }
    public String getDescripcion() { return descripcion; }
    public double getPrecio() { return precio; }
    public int getDuracionMinutos() { return duracionMinutos; }

    private String generarId() {
        return "SRV" + System.currentTimeMillis();
    }

    public static void inicializarServicios(List<Servicio> servicios) {
        servicios.add(new Servicio("Masaje Relajante", 
            "Relájate y suelta toda la tensión con nuestro masaje corporal completo", 50, 60));
        servicios.add(new Servicio("Masaje Deportivo", 
            "Diseñado para atletas y personas activas", 60, 60));
        servicios.add(new Servicio("Masaje Terapéutico", 
            "Terapia especializada para aliviar dolores crónicos", 70, 90));
        servicios.add(new Servicio("Masaje en Pareja", 
            "Vive la experiencia de relajación junto con tu ser querido", 120, 90));
    }
}
