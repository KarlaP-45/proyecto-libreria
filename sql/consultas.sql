SELECT l.id, l.titulo, g.nombre AS genero,
       l.sinopsis, l.precio, l.ejemplares
FROM libros l
JOIN generos g ON l.genero_id = g.id
ORDER BY l.id;