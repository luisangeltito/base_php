scripts base de datos
Esta nos permite sacar la inscripcion del estudiante en una convocatoria habilitada solo la habilitada

SELECT p.apellidonombre, a.nombre,s.nombre,c.nombre
FROM postulante p, inscripcion i
JOIN primeraarea a ON i.idalternativa = a.idalternativa
JOIN segundaarea s ON i.idsegunda = s.idsegunda
JOIN convocatoria c ON i.idconvocatoria = c.idconvocatoria
WHERE p.carnet = i.carnet
and p.carnet = '8324817'
and c.condicion = '1'

SELECT p.carnet, p.apellidonombre, a.nombre as primeraarea,s.nombre as segundaarea,c.nombre
FROM postulante p, inscripcion i
JOIN primeraarea a ON i.idalternativa = a.idalternativa
JOIN segundaarea s ON i.idsegunda = s.idsegunda
JOIN convocatoria c ON i.idconvocatoria = c.idconvocatoria
WHERE p.carnet = i.carnet
and c.condicion = '1'


para validar si un estudiante esta inscrito en una convocatoria activa
SELECT COUNT(i.carnet) as numero
FROM inscripcion i
JOIN convocatoria c on c.idconvocatoria=i.idconvocatoria
WHERE i.carnet="8324817"
and c.condicion='1'

permite sacar los datos del incrito y las areas espefificas para e sorteo de sus dos temas de la primera area alternativa a
SELECT i.idinscripcion,p.carnet, p.apellidonombre, a.nombre as primeraarea, a.idprimerasub1, a.idprimerasub2
FROM postulante p, inscripcion i
JOIN primeraarea a ON i.idalternativa = a.idalternativa
JOIN convocatoria c ON i.idconvocatoria = c.idconvocatoria
WHERE p.idpostulante = i.idpostulante
and p.carnet='8324817'
and c.condicion = '1'

SELECT i.idinscripcion,p.carnet, p.apellidonombre, a.nombre as primeraarea, s.nombre as area1, s.nombre as area2
FROM postulante p, inscripcion i
JOIN primeraarea a ON i.idalternativa = a.idalternativa
JOIN convocatoria c ON i.idconvocatoria = c.idconvocatoria
JOIN primerasubarea s ON s.idprimerasub = a.idprimerasub1
WHERE p.idpostulante = i.idpostulante
and p.carnet='8324817'
and c.condicion = '1'

1 = activo
0 = inactivo
Esta vuncion es la que no permite sacar valores aletorios del banco de temas solo saca temas con un estado activo
select * 
from bancotemas
WHERE idprimerasub='1'
and condicion = '1'
order by rand()
limit 1

Esta query permite cambiar un estado de activos a inactivos para volver a reiniciar los temas para sortear

update bancotemas set condicion = '1'
WHERE idprimerasub = '1'

Esta query permite cambiar solo un tema pasar de activo a inactivo nos permite dar de baja a los temas ya sorteandos
update bancotemas set condicion = '0'
WHERE idtema = '1'

Esta query oermite contar todos los temas acivos del banco de tema deacuerdo a ala alternativa
SELECT COUNT(idprimerasub) as numero 
FROM bancotemas 
WHERE idprimerasub='4' 
and condicion='1'
para validar el sorteo y no sortear dos veces aun estudiante l siguiete qury no ayudara /
Solo tenemos que obtener el estado de sorteo1 que no indicaque si 0 es que ya fue sorteado y 1 esque aun esta activo
SELECT *
FROM inscripcion
WHERE idinscripcion='403'
para listar la lista de temas del primer grupu y la lista de temas del segundo grupo
SELECT DISTINCT b.tema, b.asignatura, b.condicion
FROM bancotemas b, primeraarea p 
WHERE p.idalternativa='6' 
and p.idprimerasub1 = b.idprimerasub
UNION
SELECT DISTINCT b.tema, b.asignatura, b.condicion
FROM bancotemas b, primeraarea p 
WHERE p.idalternativa='6' 
and p.idprimerasub2 = b.idprimerasub

Esta query permite activar todos los temas esto ocurre solo cada vez que se presiona el boton listar
update bancotemas set condicion = '1'

Esta quey permite sacar el nombre la alternativa y la convocatoria temas sorteados pero los temas de la id

SELECT p.apellidonombre, r.nombre, s.idprimerasub1, s.idprimerasub2, c.nombre
FROM  inscripcion i
JOIN postulante p ON p.idpostulante=i.idpostulante
JOIN primeraarea r ON i.idalternativa = r.idalternativa
JOIN sorteotemaprimeraarea s ON s.idinscripcion = i.idinscripcion
JOIN convocatoria c ON c.idconvocatoria=i.idconvocatoria

Este qury permite sacar el listado de temas sorteados de la segunda area deacuerdo a la convocatoria
SELECT p.carnet, p.apellidonombre, a.nombre, s.idtema1,s.idtema2 
FROM inscripcion i 
JOIN sorteotemasegundaarea s ON i.idinscripcion=s.idinscripcion 
JOIN postulante p ON p.idpostulante = i.idpostulante 
JOIN segundaarea a ON a.idsegunda = i.idsegunda 
WHERE i.idconvocatoria='10'
ORDER by a.nombre ASC 
Mejorada

SELECT p.carnet, p.apellidonombre, a.nombre, b.tema as tema1,b.asignatura as asignatura1, b.numero as numero1,f.asignatura as asignatura2,f.tema as tema2, f.numero as numero2
			FROM inscripcion i 
			JOIN sorteotemaprimeraarea s ON i.idinscripcion=s.idinscripcion 
			JOIN postulante p ON p.idpostulante = i.idpostulante 
			JOIN primeraarea a ON a.idalternativa = i.idalternativa 
			JOIN bancotemas b ON b.idtema = s.idtema1 
			JOIN bancotemas f ON f.idtema = s.idtema2 
			WHERE i.idconvocatoria='1' 
			and i.idalternativa='1'
			ORDER by a.nombre ASC

321321


SELECT i.idinscripcion
FROM inscripcion i, postulante p
WHERE i.idpostulante = p.idpostulante
and p.carnet = '6152402'
