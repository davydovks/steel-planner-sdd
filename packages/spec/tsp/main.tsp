import "@typespec/http";

// ==========================================
// Справочники (Dictionaries)
// ==========================================

@doc("Тип клиента")
model CustomerType {
  @key
  @visibility(Lifecycle.Read)
  id: int32;
  name: string;
}

@doc("Роль пользователя системы")
model Role {
  @key
  @visibility(Lifecycle.Read)
  id: int32;
  name: string;
}

@doc("Этап производства")
model Stage {
  @key
  @visibility(Lifecycle.Read)
  id: int32;
  name: string;
}

// ==========================================
// Клиенты и Заказы (Customers & Orders)
// ==========================================

@doc("Клиент")
model Customer {
  @key
  @visibility(Lifecycle.Read)
  id: int32;
  name: string;
  address: string;
  TIN: string;
  type_id: int32; // Связь с CustomerType

  @visibility(Lifecycle.Read)
  type: CustomerType;
}

@doc("Заказ")
model Order {
  @key
  @visibility(Lifecycle.Read)
  id: int32;
  customer_id: int32; // Связь с Customer

  @visibility(Lifecycle.Read)
  customer: Customer;
  name: string;
  due_date: utcDateTime;
}

// ==========================================
// Конструкции и Детали (Structures & Parts)
// ==========================================

@doc("Металлоконструкция")
model Structure {
  @key
  @visibility(Lifecycle.Read)
  id: int32;
  order_id: int32; // Связь с Order

  @visibility(Lifecycle.Read)
  order: Order;
  name: string;

  @minValue(1)
  quantity: float32;
}

@doc("Деталь")
model Part {
  @key
  @visibility(Lifecycle.Read)
  id: int32;
  order_id: int32; // Связь с Order

  @visibility(Lifecycle.Read)
  order: Order;
  position: string;

  @minValue(1)
  weight: float32;
  profile: string;
}

@doc("Спецификация / Состав структуры (Связь Structure и Part)")
model PartQuantity {
  @key
  @visibility(Lifecycle.Read)
  id: int32;
  structure_id: int32; // Связь с Structure

  @visibility(Lifecycle.Read)
  structure: Structure;
  part_id: int32;      // Связь с Part

  @visibility(Lifecycle.Read)
  part: Part;

  @minValue(1)
  quantity: float32;
  position: string;
}

// ==========================================
// Пользователи и Исполнители (Users & Operators)
// ==========================================

@doc("Системный пользователь (например, мастер или отчетчик)")
model User {
  @key
  @visibility(Lifecycle.Read)
  id: int32;
  role_id: int32; // Связь с Role

  @visibility(Lifecycle.Read)
  role: Role;
  first_name: string;
  last_name: string;
}

@doc("Физический исполнитель (рабочий)")
model Operator {
  @key
  @visibility(Lifecycle.Read)
  id: int32;
  first_name: string;
  last_name: string;
  is_active: boolean;
  external_id: string;
}

@doc("Квалификация исполнителя на конкретном этапе")
model Qualification {
  @key
  @visibility(Lifecycle.Read)
  id: int32;
  stage_id: int32;   // Связь с Stage

  @visibility(Lifecycle.Read)
  stage: Stage;
  operator_id: int32; // Связь с Operator

  @visibility(Lifecycle.Read)
  operator: Operator;
}

// ==========================================
// Производство (Production & Fabrication)
// ==========================================

@doc("Производство (сборка структур)")
model Production {
  @key
  @visibility(Lifecycle.Read)
  id: int32;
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
  reportedBy: User;
}

@doc("Заготовка деталей")
model Fabrication {
  @key
  @visibility(Lifecycle.Read)
  id: int32;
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
  reportedBy: User;
}
