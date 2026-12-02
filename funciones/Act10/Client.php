<?php

class Client
{
    public function __construct(
        private string $name,
        private string $surnames,
        private string $email,
        private string $phone = '',
        private string $city = ''
    ) {}

    // Getters
    public function getName(): string { return $this->name; }
    public function getSurnames(): string { return $this->surnames; }
    public function getEmail(): string { return $this->email; }
    public function getPhone(): string { return $this->phone; }
    public function getCity(): string { return $this->city; }

    /**
     * El nombre y apellidos juntos.
     * 
     * @return string Nombre completo
     */
    public function fullName(): string
    {
        return $this->name . ' ' . $this->surnames;
    }

    /**
     * Devuelve las iniciales del nombre y los apellidos en mayúsculas.
     *
     * @return string Las dos iniciales
     */
    public function initials(): string
    {
        $first = mb_substr($this->name, 0, 1);
        $last = mb_substr($this->surnames, 0, 1);

        return mb_strtoupper($first . $last);
    }

    /**
     * Comprueba si el cliente ha facilitado un teléfono.
     *
     * @return bool True si tiene teléfono
     */
    public function hasPhone(): bool
    {
        return $this->phone !== '';
    }

    /**
     * Prepara los cinco datos del cliente para guardarlos en un archivo.
     *
     * @return array Datos del cliente con claves en inglés
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'surnames' => $this->surnames,
            'email' => $this->email,
            'phone' => $this->phone,
            'city' => $this->city,
        ];
    }

    /**
     * Construye un cliente a partir de una fila de CSV o JSON.
     *
     * @param array $data Datos leídos del archivo
     * @return self El cliente creado
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['name'] ?? '',
            $data['surnames'] ?? '',
            $data['email'] ?? '',
            $data['phone'] ?? '',
            $data['city'] ?? ''
        );
    }
}
