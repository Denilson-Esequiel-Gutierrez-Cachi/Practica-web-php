--tabla de equipos_laboratorio
CREATE TABLE
    equipos_laboratorio (
        id INT PRIMARY KEY AUTO_INCREMENT,
        numero_serie VARCHAR(50) UNIQUE,
        nombre_equipo VARCHAR(100),
        tipo enum ('Computadora', 'Proyector', 'Servidor', 'Redes'),
        fecha_adquisicion DATE,
        estado_operativo TINYINT (1)
    );

--tabla de eventos_academicos
CREATE TABLE
    eventos_academicos (
        id INT PRIMARY KEY AUTO_INCREMENT,
        titulo_evento VARCHAR(150),
        descripcion TEXT,
        fecha_evento DATETIME,
        modalidad ENUM ('Presencial', 'Virtual', 'Híbrido'),
        cupo_maximo INT
    );

--insertar datos de prueba en equipos_laboratorio
INSERT INTO
    equipos_laboratorio (
        numero_serie,
        nombre_equipo,
        tipo,
        fecha_adquisicion,
        estado_operativo
    )
VALUES
    (
        'SN12345',
        'Computadora de Escritorio',
        'Computadora',
        '2022-01-15',
        1
    ),
    (
        'SN67890',
        'Proyector Epson',
        'Proyector',
        '2021-06-20',
        1
    ),
    (
        'SN54321',
        'Servidor Dell PowerEdge',
        'Servidor',
        '2020-11-05',
        0
    ),
    (
        'SN98765',
        'Switch Cisco Catalyst',
        'Redes',
        '2019-09-10',
        1
    );

--insetar datos de prueba en eventos_academicos
INSERT INTO
    eventos_academicos (
        titulo_evento,
        descripcion,
        fecha_evento,
        modalidad,
        cupo_maximo
    )
VALUES
    (
        'Conferencia de Tecnología Educativa',
        'Una conferencia para discutir las últimas tendencias en tecnología educativa.',
        '2024-10-15 09:00:00',
        'Presencial',
        100
    ),
    (
        'Taller de Programación Web',
        'Un taller práctico para aprender a desarrollar sitios web modernos.',
        '2024-11-20 14:00:00',
        'Virtual',
        50
    ),
    (
        'Seminario de Inteligencia Artificial',
        'Un seminario para explorar los avances en inteligencia artificial y sus aplicaciones.',
        '2024-12-05 10:00:00',
        'Híbrido',
        200
    );