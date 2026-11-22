import "@typespec/http";
import "../domain/customers.tsp";
import "../domain/orders.tsp";
import "../domain/production.tsp";

using Http;

namespace SteelPlanner;

// ==========================================
// Справочники — только чтение
// ==========================================

@route("/customer-types")
interface CustomerTypes {
  @get list(): CustomerType[];
  @get read(@path id: int32): CustomerType;
}

@route("/roles")
interface Roles {
  @get list(): Role[];
  @get read(@path id: int32): Role;
}

@route("/stages")
interface Stages {
  @get list(): Stage[];
  @get read(@path id: int32): Stage;
}

// ==========================================
// Клиенты и заказы
// ==========================================

@route("/customers")
interface Customers {
  @get list(): Customer[];
  @get read(@path id: int32): Customer;
  @post create(@body body: Customer): Customer;
  @patch update(@path id: int32, @body body: Customer): Customer;
  @delete delete(@path id: int32): void;
}

@route("/orders")
interface Orders {
  @get list(): Order[];
  @get read(@path id: int32): Order;
  @post create(@body body: Order): Order;
  @patch update(@path id: int32, @body body: Order): Order;
  @delete delete(@path id: int32): void;
}

@route("/structures")
interface Structures {
  @get list(): Structure[];
  @get read(@path id: int32): Structure;
  @post create(@body body: Structure): Structure;
  @patch update(@path id: int32, @body body: Structure): Structure;
  @delete delete(@path id: int32): void;
}

@route("/parts")
interface Parts {
  @get list(): Part[];
  @get read(@path id: int32): Part;
  @post create(@body body: Part): Part;
  @patch update(@path id: int32, @body body: Part): Part;
  @delete delete(@path id: int32): void;
}

@route("/part-quantities")
interface PartQuantities {
  @get list(): PartQuantity[];
  @get read(@path id: int32): PartQuantity;
  @post create(@body body: PartQuantity): PartQuantity;
  @patch update(@path id: int32, @body body: PartQuantity): PartQuantity;
  @delete delete(@path id: int32): void;
}

// ==========================================
// Пользователи и производство
// ==========================================

@route("/users")
interface Users {
  @get list(): User[];
  @get read(@path id: int32): User;
  @post create(@body body: User): User;
  @patch update(@path id: int32, @body body: User): User;
  @delete delete(@path id: int32): void;
}

@route("/operators")
interface Operators {
  @get list(): Operator[];
  @get read(@path id: int32): Operator;
  @post create(@body body: Operator): Operator;
  @patch update(@path id: int32, @body body: Operator): Operator;
  @delete delete(@path id: int32): void;
}

@route("/qualifications")
interface Qualifications {
  @get list(): Qualification[];
  @get read(@path id: int32): Qualification;
  @post create(@body body: Qualification): Qualification;
  @patch update(@path id: int32, @body body: Qualification): Qualification;
  @delete delete(@path id: int32): void;
}

@route("/production-records")
interface ProductionRecords {
  @get list(): ProductionRecord[];
  @get read(@path id: int32): ProductionRecord;
  @post create(@body body: ProductionRecord): ProductionRecord;
  @patch update(@path id: int32, @body body: ProductionRecord): ProductionRecord;
  @delete delete(@path id: int32): void;
}

@route("/fabrication-records")
interface FabricationRecords {
  @get list(): FabricationRecord[];
  @get read(@path id: int32): FabricationRecord;
  @post create(@body body: FabricationRecord): FabricationRecord;
  @patch update(@path id: int32, @body body: FabricationRecord): FabricationRecord;
  @delete delete(@path id: int32): void;
}
