# Arquitectura final del Sistema de Papeletas Digitales V2

Fecha: 2026-05-08  
Enfoque: diseno de un nuevo sistema de papeletas digitales, manteniendo la experiencia operativa del sistema original, pero con una arquitectura optimizada, reglas claras y soporte para jerarquia institucional real.

## 1. Vision general

El Sistema de Papeletas Digitales V2 gestionara solicitudes de permiso laboral en una entidad con dependencias jerarquicas. El sistema cubrira:

- Creacion de papeletas por empleados.
- Aprobacion por encargados de dependencias.
- Escalamiento a dependencia padre o RRHH.
- Segunda aprobacion obligatoria por RRHH.
- Firma digital obligatoria para aprobadores.
- Seguimiento fisico obligatorio de salida y entrada.
- Cierre automatico de seguimiento al final de jornada.
- Registro de eventos biometricos ZKTeco.
- Reportes, auditoria y trazabilidad.

La V2 parte de una regla central: toda papeleta es para un unico dia. El empleado no declara hora de salida ni retorno al crear la solicitud; esas horas se registran en seguimiento fisico.

## 2. Reglas funcionales confirmadas

### 2.1 Dependencias jerarquicas

La entidad tiene una estructura de dependencias en forma de arbol, sin restriccion de niveles.

Ejemplo:

```text
Entidad
  Gerencia Municipal
    Subgerencia A
      Oficina A1
        Area A1.1
    Subgerencia B
  Recursos Humanos
```

Cada dependencia puede tener:

- Dependencia padre.
- Subdependencias.
- Empleados.
- Uno o varios encargados.

### 2.2 Encargados de dependencias

Una persona puede tener una o varias dependencias bajo su cargo.

Un encargado puede aprobar:

- Solicitudes de empleados de sus dependencias directas.
- Solicitudes de empleados de subdependencias cuando corresponde escalamiento.
- Solicitudes de subdependencias si el encargado directo no esta disponible.

Si una dependencia tiene varios encargados activos, cualquiera puede aprobar.

### 2.3 Cargo de confianza

Algunos encargados de dependencias superiores tienen condicion de cargo de confianza.

Regla:

- Un usuario con cargo de confianza queda fuera del sistema de papeletas para sus salidas.
- No necesita solicitar permiso para salir.
- No genera seguimiento de papeleta.

Modelado recomendado:

- La condicion de cargo de confianza debe estar en la asignacion como encargado, no directamente en el usuario.

Motivo:

- Un usuario puede tener cargo de confianza en una dependencia y luego dejar de tenerlo.
- La condicion depende del cargo/asignacion, no de la persona para siempre.

### 2.4 Fecha del permiso

Toda papeleta debe tener `permission_date`.

Regla:

- Por defecto, `permission_date` es el dia en que se crea la solicitud.
- El permiso es solo para ese dia.
- Para casos especiales, se puede permitir solicitar un dia antes, pero el permiso sigue aplicando a un unico `permission_date`.

No se manejan permisos de varios dias en esta version.

### 2.5 Seguimiento fisico obligatorio

Segun el RIS, el seguimiento fisico es obligatorio.

Toda papeleta aprobada debe generar un registro de seguimiento.

El seguimiento registra:

- Salida real.
- Retorno real, si corresponde.
- Cierre automatico al final de jornada si no hay retorno.
- Tiempo real usado.

El empleado no indica la hora al solicitar; se controla con RRHH, escaneo o ZKTeco.

### 2.6 Cierre automatico a las 5 p. m.

Debe existir un job programado que cierre seguimientos pendientes al final de la jornada, por ejemplo a las 5:00 p. m.

Uso:

- Permisos aprobados para el dia.
- Casos donde el empleado salio y no retorna antes del cierre de jornada.
- Casos que por su naturaleza son sin retorno dentro de la jornada.

El seguimiento debe quedar cerrado como `auto_closed`.

### 2.7 Aprobacion de primera instancia

La primera instancia corresponde al encargado directo de la dependencia del empleado.

Reglas:

- Si el empleado pertenece a una dependencia con encargado activo, aprueba ese encargado.
- Si hay varios encargados, cualquiera puede aprobar.
- Si el encargado directo no puede aprobar, el empleado puede saltar al encargado de la dependencia padre.
- Si no esta disponible el encargado directo ni el encargado padre, se puede enviar directo a RRHH.
- Se deja libre la opcion de enviar directo a RRHH cuando el encargado directo no esta disponible.
- El motivo del salto es opcional.

### 2.8 Si solicita un encargado

Cuando un encargado solicita permiso:

- No puede aprobarse a si mismo.
- Su primera instancia la realiza el encargado de la dependencia padre o un encargado superior.
- Si no hay aprobador superior disponible, puede ir directo a RRHH.

### 2.9 Si solicita un usuario RRHH

RRHH tambien es una dependencia hija de la estructura institucional.

Cuando un usuario RRHH solicita permiso:

- La primera instancia la aprueba el encargado de la dependencia padre/superior de RRHH.
- La segunda instancia la aprueba otro usuario RRHH.
- El mismo usuario RRHH solicitante nunca puede aprobar su propia solicitud.

### 2.10 Segunda instancia RRHH

RRHH siempre es segunda instancia, salvo cuando no hay primera instancia disponible o se envio directo a RRHH.

Reglas:

- Puede haber varios aprobadores RRHH.
- Cualquier RRHH activo puede aprobar.
- El sistema debe registrar exactamente que usuario RRHH aprobo.
- Un usuario nunca puede aprobar su propia solicitud.

### 2.11 Firma digital

La firma digital es obligatoria para:

- Encargado que aprueba primera instancia.
- Usuario RRHH que aprueba segunda instancia.

Regla clave:

- La aprobacion no se completa hasta que la firma digital se complete.

Si la firma falla o se cancela:

- La aprobacion queda pendiente.
- La solicitud no avanza de estado.

### 2.12 Rechazo

Si primera instancia rechaza:

- La solicitud queda rechazada.
- No pasa a RRHH.

Si RRHH rechaza:

- La solicitud queda rechazada.
- No se genera seguimiento.

### 2.13 Documentos

Los documentos son obligatorios dependiendo del tipo de permiso.

Reglas:

- Algunos tipos no requieren documentos.
- Algunos tipos requieren documentos antes de enviar.
- Algunos tipos pueden permitir enviar, pero RRHH no debe aprobar sin documentos.

### 2.14 Permisos directos creados por RRHH

RRHH puede crear una papeleta directa para un empleado.

Criterio recomendado:

- La papeleta queda aprobada administrativamente.
- Debe quedar auditada.
- Debe generar seguimiento.
- Debe registrar que fue creada por RRHH.
- Si se requiere firma, debe firmarla el RRHH que la crea o aprueba.

### 2.15 Salida sin permiso aprobado

Si ZKTeco registra una salida sin papeleta aprobada para ese dia:

- El evento debe registrarse.
- Debe marcarse como `without_permission`.
- Debe aparecer en reportes/alertas para RRHH.

## 3. Modelo organizacional

## 3.1 Department

Representa una dependencia institucional.

Tabla: `departments`

Campos:

- `id`
- `code`
- `name`
- `parent_id`
- `level`
- `path`
- `is_active`
- `created_at`
- `updated_at`

Notas tecnicas:

- `parent_id` permite arbol sin limite de niveles.
- `path` puede guardar una ruta materializada para consultas rapidas, por ejemplo `/1/4/9/`.
- `level` ayuda a ordenar y mostrar jerarquia.

Relaciones:

- Tiene muchos usuarios.
- Tiene muchos encargados.
- Pertenece a una dependencia padre.
- Tiene muchas subdependencias.

## 3.2 DepartmentManager

Representa que usuario esta a cargo de una dependencia.

Tabla: `department_managers`

Campos:

- `id`
- `department_id`
- `user_id`
- `manager_type`
- `is_trust_position`
- `starts_at`
- `ends_at`
- `is_active`
- `created_by`
- `created_at`
- `updated_at`

Valores de `manager_type`:

- `principal`
- `suplente`
- `encargado`

Reglas:

- Un usuario puede tener varias dependencias a cargo.
- Una dependencia puede tener varios encargados activos.
- Una asignacion puede tener fechas de inicio y fin.
- Si `is_trust_position = true`, ese encargado no necesita solicitar papeleta para salir.

Esta tabla cubre encargaturas permanentes y temporales. No se necesita `TemporaryOfficeAssignment`.

## 4. Modelo de usuarios y roles

## 4.1 User

Tabla: `users`

Campos:

- `id`
- `dni`
- `first_name`
- `last_name`
- `name`
- `email`
- `password`
- `department_id`
- `role_id`
- `is_active`
- `last_login_at`
- `email_verified_at`
- `created_at`
- `updated_at`

Relaciones:

- Pertenece a un departamento.
- Pertenece a un rol.
- Tiene solicitudes.
- Tiene aprobaciones decididas.
- Puede ser encargado de muchos departamentos.

Metodos recomendados:

- `hasRole($role)`
- `managedDepartments()`
- `activeManagedDepartments()`
- `hasTrustPosition()`
- `canRequestPermission()`

Regla:

- `canRequestPermission()` debe retornar falso si el usuario tiene una asignacion activa como cargo de confianza.

## 4.2 Role

Tabla: `roles`

Roles base:

- `empleado`
- `encargado`
- `rrhh`
- `admin`

Nota:

Un usuario puede ser encargado por su asignacion en `department_managers`, pero se puede mantener rol `encargado` para acceso a bandejas y UI.

## 5. Modelo de papeletas

## 5.1 PermissionType

Tabla: `permission_types`

Campos:

- `id`
- `code`
- `name`
- `description`
- `with_pay`
- `document_policy`
- `approval_flow`
- `rules`
- `is_active`
- `created_at`
- `updated_at`

Valores de `document_policy`:

- `none`
- `recommended`
- `required_before_submit`
- `required_before_hr_approval`

Valores de `approval_flow`:

- `department_then_hr`
- `hr_only`
- `department_only`
- `direct_hr_approved`

Ejemplo de `rules`:

```json
{
  "required_documents": ["certificado_medico"],
  "recommended_documents": [],
  "allow_previous_day_request": true,
  "requires_department_manager_signature": true,
  "requires_hr_signature": true,
  "auto_close_at_end_of_day": true,
  "end_of_day_time": "17:00"
}
```

## 5.2 PermissionRequest

Tabla: `permission_requests`

Campos:

- `id`
- `request_number`
- `user_id`
- `department_id`
- `permission_type_id`
- `permission_date`
- `reason`
- `status`
- `first_instance_strategy`
- `first_instance_skip_reason`
- `current_approval_step`
- `submitted_at`
- `approved_at`
- `rejected_at`
- `cancelled_at`
- `created_by`
- `approved_directly_by_hr`
- `metadata`
- `created_at`
- `updated_at`

Estados:

- `draft`
- `pending_department`
- `pending_parent_department`
- `pending_hr`
- `approved`
- `rejected`
- `cancelled`
- `expired`

Valores de `first_instance_strategy`:

- `direct_department`
- `parent_department`
- `hr_direct`

Uso:

- `direct_department`: va al encargado directo.
- `parent_department`: el empleado salto al encargado padre.
- `hr_direct`: el empleado salto directo a RRHH.

Reglas:

- Toda solicitud tiene `permission_date`.
- Por defecto, `permission_date = hoy`.
- El permiso es solo para un dia.
- Si el usuario es cargo de confianza, no debe poder crear solicitud.
- Si el solicitante es encargado de su propio departamento, no se autoaprueba; se escala al padre.

## 5.3 PermissionDocument

Tabla: `permission_documents`

Campos:

- `id`
- `permission_request_id`
- `document_type`
- `original_name`
- `stored_name`
- `disk`
- `path`
- `mime_type`
- `size_bytes`
- `sha256`
- `uploaded_by`
- `deleted_at`
- `created_at`
- `updated_at`

Reglas:

- Validar MIME.
- Calcular hash.
- Servir por controlador autorizado.
- Auditar subida y eliminacion.

## 6. Modelo de aprobaciones

## 6.1 Approval

Tabla: `approvals`

Campos:

- `id`
- `permission_request_id`
- `step`
- `approval_type`
- `target_department_id`
- `target_role`
- `status`
- `decided_by`
- `comments`
- `decided_at`
- `decision_method`
- `requires_signature`
- `signature_completed_at`
- `metadata`
- `created_at`
- `updated_at`

Valores de `approval_type`:

- `department_manager`
- `parent_department_manager`
- `hr`
- `hr_direct`

Estados:

- `pending`
- `approved`
- `rejected`
- `cancelled`
- `skipped`

Reglas:

- Un usuario no puede aprobar su propia solicitud.
- Si `requires_signature = true`, la aprobacion solo pasa a `approved` cuando la firma se completa.
- Para RRHH, `decided_by` debe ser distinto del solicitante.

## 6.2 ApprovalDecision

Tabla: `approval_decisions`

Historial inmutable.

Campos:

- `id`
- `approval_id`
- `permission_request_id`
- `actor_id`
- `action`
- `from_status`
- `to_status`
- `comments`
- `ip_address`
- `user_agent`
- `metadata`
- `created_at`

Acciones:

- `approved`
- `rejected`
- `signature_started`
- `signature_completed`
- `cancelled`

## 7. Resolucion de aprobadores

## 7.1 Servicio ApprovalResolver

Responsabilidades:

- Determinar aprobador directo.
- Determinar aprobador padre.
- Determinar si RRHH puede aprobar.
- Evitar autoaprobacion.
- Resolver casos de usuarios encargados.
- Resolver usuarios RRHH que solicitan permisos.

## 7.2 Regla normal

Empleado comun:

1. Buscar encargados activos de su departamento.
2. Excluir al propio solicitante.
3. Si existen, primera instancia es `department_manager`.
4. Luego pasa a RRHH.

## 7.3 Si no hay encargado directo disponible

El empleado puede elegir:

- Enviar al encargado de dependencia padre.
- Enviar directo a RRHH.

Si elige dependencia padre:

1. Buscar encargados activos de la dependencia padre.
2. Excluir al solicitante.
3. Si existen, primera instancia es `parent_department_manager`.
4. Luego pasa a RRHH.

Si no existen encargados padre:

- Debe poder enviarse a RRHH.

## 7.4 Si solicita un encargado

1. Detectar si el solicitante es encargado activo de su dependencia.
2. No permitir que apruebe su propia solicitud.
3. Buscar encargado de dependencia padre.
4. Si existe, primera instancia padre.
5. Si no existe, directo a RRHH.
6. Segunda instancia RRHH, si la primera no fue RRHH.

## 7.5 Si solicita un usuario RRHH

1. Primera instancia: encargado de dependencia padre/superior de RRHH.
2. Segunda instancia: otro usuario RRHH.
3. Excluir siempre al solicitante.
4. Si no hay otro RRHH disponible, el sistema debe bloquear la aprobacion y alertar a admin/RRHH.

## 7.6 Si solicita cargo de confianza

No aplica.

Regla:

- No debe crear papeleta.
- Queda fuera del sistema de papeletas.

## 8. Seguimiento fisico

## 8.1 PermissionTracking

Tabla: `permission_trackings`

Campos:

- `id`
- `permission_request_id`
- `employee_dni`
- `permission_date`
- `status`
- `departure_datetime`
- `return_datetime`
- `actual_minutes_used`
- `departure_source`
- `return_source`
- `registered_by_user_id`
- `departure_agent_id`
- `return_agent_id`
- `auto_closed_at`
- `auto_close_reason`
- `notes`
- `created_at`
- `updated_at`

Estados:

- `pending_departure`
- `out`
- `returned`
- `overdue`
- `auto_closed`
- `cancelled`

Sources:

- `manual`
- `zkteco`
- `system`

Reglas:

- Se crea automaticamente al aprobar la solicitud.
- Es obligatorio para toda papeleta aprobada.
- La salida debe registrarse dentro de `permission_date`.
- El retorno debe registrarse dentro de `permission_date`, salvo cierre automatico.
- El cierre automatico ocurre al final de jornada.

## 8.2 Job de cierre automatico

Comando sugerido:

```text
php artisan tracking:auto-close-day
```

Programacion:

```text
Todos los dias a las 17:00
```

Responsabilidad:

- Buscar trackings de `permission_date = hoy`.
- Si estado es `pending_departure`, cerrar como `auto_closed` si RRHH define que fue permiso sin salida registrada, o marcar revision segun regla.
- Si estado es `out`, cerrar como `auto_closed`.
- Guardar `auto_closed_at`.
- Guardar motivo.
- Notificar a RRHH si corresponde.

Regla recomendada:

- Si esta `out` y no retorno, cerrar con `return_datetime = fin de jornada`.
- Calcular minutos desde salida hasta fin de jornada.
- Marcar `return_source = system`.

## 8.3 AccessEvent

Tabla: `access_events`

Campos:

- `id`
- `agent_id`
- `employee_dni`
- `event_type`
- `event_datetime`
- `zkteco_event_id`
- `raw_payload`
- `processing_status`
- `processing_message`
- `permission_tracking_id`
- `processed_at`
- `created_at`

Estados de procesamiento:

- `pending`
- `processed`
- `without_permission`
- `ignored`
- `error`

Regla:

- Si no hay papeleta aprobada para ese DNI y fecha, registrar como `without_permission`.

## 9. Firma digital

## 9.1 DigitalSignature

Tabla: `digital_signatures`

Campos:

- `id`
- `permission_request_id`
- `approval_id`
- `user_id`
- `provider`
- `signature_stage`
- `certificate_serial`
- `signature_hash`
- `document_hash`
- `document_path`
- `signed_at`
- `is_valid`
- `validation_status`
- `certificate_data`
- `metadata`
- `created_at`
- `updated_at`

Stages:

- `department_manager`
- `parent_department_manager`
- `hr`

Reglas:

- La firma es obligatoria para toda aprobacion.
- La aprobacion se completa solo al finalizar firma.
- La firma debe pertenecer al usuario que aprueba.

## 10. Servicios principales

## 10.1 PermissionWorkflow

Responsable de:

- Crear solicitud.
- Validar cargo de confianza.
- Establecer `permission_date`.
- Actualizar borrador.
- Enviar solicitud.
- Cancelar solicitud.
- Crear primer paso de aprobacion.

## 10.2 ApprovalResolver

Responsable de:

- Resolver aprobadores por departamento.
- Resolver aprobadores por dependencia padre.
- Resolver aprobadores RRHH.
- Excluir al solicitante.
- Verificar asignaciones activas.
- Determinar si se puede enviar directo a RRHH.

## 10.3 ApprovalWorkflow

Responsable de:

- Crear aprobaciones.
- Iniciar aprobacion con firma.
- Completar aprobacion al recibir firma.
- Rechazar.
- Avanzar a RRHH.
- Finalizar como aprobado.
- Crear tracking.

## 10.4 SignatureWorkflow

Responsable de:

- Iniciar firma.
- Validar usuario firmante.
- Procesar callback FIRMA PERU.
- Crear `DigitalSignature`.
- Notificar a `ApprovalWorkflow` que la firma termino.

## 10.5 TrackingWorkflow

Responsable de:

- Registrar salida.
- Registrar retorno.
- Calcular minutos.
- Cerrar automaticamente.
- Procesar estados.

## 10.6 AccessEventProcessor

Responsable de:

- Recibir evento ZKTeco.
- Guardar evento crudo.
- Buscar tracking aprobado.
- Registrar salida/retorno.
- Marcar sin permiso si no hay tracking.

## 10.7 AuditService

Responsable de:

- Registrar eventos criticos.
- Guardar actor, entidad, IP, user agent y cambios.

## 11. Procesos principales

## 11.1 Crear papeleta

1. Usuario ingresa a nueva papeleta.
2. Sistema verifica que no sea cargo de confianza.
3. Sistema asigna `permission_date = hoy` por defecto.
4. Usuario elige tipo de permiso.
5. Usuario escribe motivo.
6. Usuario adjunta documentos requeridos.
7. Guarda como borrador.

Resultado:

- Solicitud `draft`.

## 11.2 Enviar papeleta

1. Usuario envia solicitud.
2. Sistema valida documentos.
3. Usuario puede elegir estrategia de primera instancia:
   - Encargado directo.
   - Encargado padre.
   - RRHH directo.
4. Sistema resuelve aprobadores.
5. Solicitud pasa al estado correspondiente.
6. Se crea `Approval`.
7. Se notifica a aprobadores.

## 11.3 Aprobar primera instancia

1. Encargado abre bandeja.
2. Sistema muestra solicitudes de dependencias que puede aprobar.
3. Encargado inicia aprobacion.
4. Sistema inicia firma digital.
5. FIRMA PERU completa firma.
6. Sistema marca aprobacion como aprobada.
7. Solicitud pasa a `pending_hr`.

## 11.4 Aprobar RRHH

1. RRHH abre bandeja.
2. Selecciona solicitud.
3. Sistema valida que no sea el solicitante.
4. RRHH inicia firma.
5. Firma completa.
6. Solicitud pasa a `approved`.
7. Sistema crea `PermissionTracking` obligatorio.

## 11.5 Rechazar solicitud

1. Aprobador ingresa comentario.
2. Sistema registra rechazo.
3. Solicitud pasa a `rejected`.
4. No avanza a siguiente instancia.
5. Se notifica al empleado.

## 11.6 Registrar salida

1. RRHH o ZKTeco envia DNI.
2. Sistema busca tracking aprobado para `permission_date`.
3. Si existe y esta `pending_departure`, registra salida.
4. Tracking pasa a `out`.

## 11.7 Registrar retorno

1. RRHH o ZKTeco envia DNI.
2. Sistema busca tracking en `out`.
3. Registra retorno.
4. Calcula minutos reales.
5. Tracking pasa a `returned`.

## 11.8 Salida sin permiso

1. ZKTeco envia evento.
2. Sistema no encuentra tracking aprobado para ese DNI y fecha.
3. Guarda `AccessEvent` como `without_permission`.
4. Genera alerta para RRHH.

## 11.9 Cierre automatico de jornada

1. Scheduler ejecuta job a las 17:00.
2. Busca trackings del dia sin retorno.
3. Cierra con estado `auto_closed`.
4. Calcula tiempo hasta fin de jornada.
5. Registra auditoria.

## 12. Autorizacion

Policies necesarias:

- `PermissionRequestPolicy`
- `ApprovalPolicy`
- `PermissionDocumentPolicy`
- `PermissionTrackingPolicy`
- `DepartmentPolicy`
- `DepartmentManagerPolicy`
- `ReportPolicy`
- `AgentPolicy`

Reglas:

- Empleado ve solo lo suyo.
- Cargo de confianza no crea papeletas.
- Encargado aprueba dependencias bajo su cargo.
- Encargado padre aprueba si la solicitud fue escalada.
- RRHH aprueba etapa RRHH, excepto su propia solicitud.
- Admin administra configuracion.

## 13. Reportes requeridos

Reportes minimos:

- Solicitudes por estado.
- Solicitudes por tipo.
- Solicitudes por dependencia.
- Solicitudes escaladas al padre.
- Solicitudes enviadas directo a RRHH.
- Rechazos por instancia.
- Aprobaciones por encargado.
- Aprobaciones por RRHH.
- Seguimientos pendientes de salida.
- Empleados fuera.
- Seguimientos cerrados automaticamente.
- Eventos sin permiso.
- Tiempos reales usados por dependencia.
- Eventos ZKTeco procesados/no procesados.

## 14. Plan de implementacion

## Fase 1: base institucional

Objetivo:

Crear usuarios, roles, dependencias y encargados.

Tareas:

- Crear `departments`.
- Crear `department_managers`.
- Crear jerarquia ilimitada.
- Crear roles.
- Crear CRUD de dependencias.
- Crear asignacion de encargados.
- Agregar `is_trust_position`.

## Fase 2: papeletas

Objetivo:

Crear solicitudes de un solo dia.

Tareas:

- Crear `permission_types`.
- Crear `permission_requests`.
- Crear `permission_documents`.
- Implementar `permission_date`.
- Validar cargo de confianza.
- Crear formularios.
- Crear documentos obligatorios por tipo.

## Fase 3: aprobaciones jerarquicas

Objetivo:

Implementar primera instancia flexible y RRHH.

Tareas:

- Crear `approvals`.
- Crear `approval_decisions`.
- Crear `ApprovalResolver`.
- Crear `ApprovalWorkflow`.
- Implementar encargado directo.
- Implementar encargado padre.
- Implementar RRHH directo.
- Impedir autoaprobacion.

## Fase 4: firma digital

Objetivo:

Aprobaciones solo con firma completa.

Tareas:

- Crear `digital_signatures`.
- Crear `SignatureWorkflow`.
- Crear `FirmaPeruClient`.
- Asociar firma a aprobacion.
- Completar aprobacion al terminar firma.

## Fase 5: seguimiento obligatorio

Objetivo:

Controlar salida/retorno.

Tareas:

- Crear `permission_trackings`.
- Crear tracking al aprobar RRHH.
- Registrar salida.
- Registrar retorno.
- Crear job de cierre 17:00.
- Crear alertas.

## Fase 6: ZKTeco

Objetivo:

Procesar eventos biometricos.

Tareas:

- Crear `agents`.
- Crear `agent_tokens` con hash.
- Crear `access_events`.
- Procesar salida/retorno.
- Registrar `without_permission`.

## Fase 7: reportes y auditoria

Objetivo:

Trazabilidad total.

Tareas:

- Crear `audit_events`.
- Crear reportes RRHH.
- Crear exportaciones.
- Crear dashboards.

## 15. Pruebas obligatorias

Casos clave:

- Cargo de confianza no puede crear papeleta.
- Empleado crea papeleta con `permission_date` por defecto.
- Encargado directo aprueba.
- Encargado padre aprueba por escalamiento.
- RRHH aprueba directo si se omite primera instancia.
- Usuario no puede aprobar su propia solicitud.
- Usuario RRHH solicitante requiere otro RRHH.
- Rechazo detiene flujo.
- Aprobacion no avanza sin firma.
- Aprobacion final crea tracking.
- Salida sin permiso genera evento `without_permission`.
- Job 17:00 cierra seguimiento sin retorno.

## 16. Decisiones tecnicas recomendadas

- Laravel Policies para autorizacion.
- Servicios para reglas de negocio.
- Controladores delgados.
- Tablas de auditoria inmutables.
- Tokens de agente hasheados.
- Credenciales FIRMA PERU en `.env`.
- Documentos fuera de `public`.
- Jobs para cierre de jornada y notificaciones.
- Indices en campos de estado, fecha, usuario y dependencia.
- Uso de transacciones en aprobaciones y firma.

## 17. Criterios de exito

La V2 sera correcta si:

- Representa dependencias ilimitadas en arbol.
- Permite varios encargados por dependencia.
- Permite un encargado con varias dependencias.
- Escala correctamente al padre o RRHH.
- Impide autoaprobacion siempre.
- Maneja correctamente solicitudes de usuarios RRHH.
- Excluye cargos de confianza del sistema de papeletas.
- Exige firma digital para aprobar.
- Crea seguimiento obligatorio al aprobar.
- Cierra seguimientos de jornada automaticamente.
- Registra salidas sin permiso.
- Mantiene auditoria completa.

