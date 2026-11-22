import "@typespec/http";

// ==========================================
// Справочники (Dictionaries)
// ==========================================

@doc("Тип клиента")
model CustomerType {
  @key id: int32;
  name: string;
}

@doc("Роль пользователя системы")
model Role {
  @key id: int32;
  name: string;
}

@doc("Этап производства")
model Stage {
  @key id: int32;
  name: string;
}

// ==========================================
// Клиенты и Заказы (Customers & Orders)
// ==========================================

@doc("Клиент")
model Customer {
  @key id: int32;
  name: string;
  address: string;
  TIN: string;
  type_id: int32; // Связь с CustomerType
}

@doc("Заказ")
model Order {
  @key id: int32;
  customer_id: int32; // Связь с Customer
  name: string;
  due_date: utcDateTime;
}

// ==========================================
// Конструкции и Детали (Structures & Parts)
// ==========================================

@doc("Металлоконструкция")
model Structure {
  @key id: int32;
  order_id: int32; // Связь с Order
  name: string;

  @minValue(1)
  quantity: float32;
}

@doc("Деталь")
model Part {
  @key id: int32;
  order_id: int32; // Связь с Order
  position: string;

  @minValue(1)
  weight: float32;
  profile: string;
}

@doc("Спецификация / Состав структуры (Связь Structure и Part)")
model PartQuantity {
  @key id: int32;
  structure_id: int32; // Связь с Structure
  part_id: int32;      // Связь с Part

  @minValue(1)
  quantity: float32;
  position: string;
}

// ==========================================
// Пользователи и Исполнители (Users & Operators)
// ==========================================

@doc("Системный пользователь (например, мастер или отчетчик)")
model User {
  @key id: int32;
  role_id: int32; // Связь с Role
  first_name: string;
  last_name: string;
}

@doc("Физический исполнитель (рабочий)")
model Operator {
  @key id: int32;
  first_name: string;
  last_name: string;
  is_active: boolean;
  external_id: string;
}

@doc("Квалификация исполнителя на конкретном этапе")
model Qualification {
  @key id: int32;
  stage_id: int32;   // Связь с Stage
  operator_id: int32; // Связь с Operator
}

// ==========================================
// Производство (Production & Fabrication)
// ==========================================

@doc("Производство (сборка структур)")
model Production {
  @key id: int32;
  structure_id: int32; // Связь с Structure
  stage_id: int32;     // Связь с Stage
  operator_id: int32;  // Связь с Operator
  quantity: float32;
  timestamp: utcDateTime;
  reported_by: int32;  // Связь с User
}

@doc("Заготовка деталей")
model Fabrication {
  @key id: int32;
  part_id: int32;      // Связь с Part
  operator_id: int32;  // Связь с Operator
  quantity: int32;
  timestamp: utcDateTime;
  reported_by: int32;  // Связь с User
}
