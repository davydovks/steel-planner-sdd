import "../common/base.tsp";

namespace SteelPlanner;

// ==========================================
// Справочники (Dictionaries)
// ==========================================

@doc("Тип клиента")
model CustomerType {
  ...BaseEntity;
  name: string;
}

@doc("Клиент")
model Customer {
  ...BaseEntity;
  name: string;
  address: string;
  TIN: string;
  type_id: int32; // Связь с CustomerType

  @visibility(Lifecycle.Read)
  type: CustomerType;
}
