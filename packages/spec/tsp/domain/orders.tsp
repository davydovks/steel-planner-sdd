import "../common/base.tsp";
import "./customers.tsp";

namespace SteelPlanner;

// ==========================================
// Клиенты и Заказы (Customers & Orders)
// ==========================================

@doc("Заказ")
model Order {
  ...BaseEntity;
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
  ...BaseEntity;
  order_id: int32; // Связь с Order

  @visibility(Lifecycle.Read)
  order: Order;
  name: string;

  @minValue(1)
  quantity: float32;
}

@doc("Деталь")
model Part {
  ...BaseEntity;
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
  ...BaseEntity;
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
