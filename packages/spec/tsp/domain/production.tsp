import "../common/base.tsp";
import "./orders.tsp";

namespace SteelPlanner;

// ==========================================
// Справочники (Dictionaries)
// ==========================================

@doc("Роль пользователя системы")
model Role {
  ...BaseEntity;
  name: string;
}

@doc("Этап производства")
model Stage {
  ...BaseEntity;
  name: string;
}

// ==========================================
// Пользователи и Исполнители (Users & Operators)
// ==========================================

@doc("Системный пользователь (например, мастер или отчетчик)")
model User {
  ...BaseEntity;
  role_id: int32; // Связь с Role

  @visibility(Lifecycle.Read)
  role: Role;
  first_name: string;
  last_name: string;
  email: string;

  @visibility(Lifecycle.Create, Lifecycle.Update)
  password: string;
}

@doc("Физический исполнитель (рабочий)")
model Operator {
  ...BaseEntity;
  first_name: string;
  last_name: string;
  is_active: boolean;
  external_id: string;
}

@doc("Квалификация исполнителя на конкретном этапе")
model Qualification {
  ...BaseEntity;
  stage_id: int32;   // Связь с Stage

  @visibility(Lifecycle.Read)
  stage: Stage;
  operator_id: int32; // Связь с Operator

  @visibility(Lifecycle.Read)
  operator: Operator;
}

// ==========================================
// Записи производства и заготовки деталей
// ==========================================

@doc("Запись о производстве (сборка структур)")
model ProductionRecord {
  ...BaseEntity;
  structure_id: int32; // Связь с Structure

  @visibility(Lifecycle.Read)
  structure: Structure;
  stage_id: int32;     // Связь с Stage

  @visibility(Lifecycle.Read)
  stage: Stage;
  operator_id: int32;  // Связь с Operator

  @visibility(Lifecycle.Read)
  operator: Operator;
  quantity: float32;
  timestamp: utcDateTime;
  reported_by: int32;  // Связь с User

  @visibility(Lifecycle.Read)
  reporter: User;
}

@doc("Запись о заготовке деталей")
model FabricationRecord {
  ...BaseEntity;
  part_id: int32;      // Связь с Part

  @visibility(Lifecycle.Read)
  part: Part;
  operator_id: int32;  // Связь с Operator

  @visibility(Lifecycle.Read)
  operator: Operator;
  quantity: int32;
  timestamp: utcDateTime;
  reported_by: int32;  // Связь с User

  @visibility(Lifecycle.Read)
  reporter: User;
}
