import "@typespec/http";
import "../domain/customers.tsp";
import "../domain/orders.tsp";
import "../domain/production.tsp";
import "../common/errors.tsp";

using Http;

namespace SteelPlanner;

// ==========================================
// Справочники — только чтение
// ==========================================

@route("/customer-types")
@tag("CustomerTypes")
interface CustomerTypes {
  @get list(): CustomerType[] | ApiError;
  @get read(@path id: int32): CustomerType | ApiError;
}

@route("/roles")
@tag("Roles")
interface Roles {
  @get list(): Role[] | ApiError;
  @get read(@path id: int32): Role | ApiError;
}

@route("/stages")
@tag("Stages")
interface Stages {
  @get list(): Stage[] | ApiError;
  @get read(@path id: int32): Stage | ApiError;
}

// ==========================================
// Клиенты и заказы
// ==========================================

@route("/customers")
@tag("Customers")
interface Customers {
  @get list(): Customer[] | ApiError;
  @get read(@path id: int32): Customer | ApiError;
  @post create(@body body: Create<Customer>): Customer | ApiError;
  @patch update(@path id: int32, @body body: Update<Customer>): Customer | ApiError;
  @delete delete(@path id: int32): void | ApiError;
}

@route("/orders")
@tag("Orders")
interface Orders {
  @get list(): Order[] | ApiError;
  @get read(@path id: int32): Order | ApiError;
  @post create(@body body: Create<Order>): Order | ApiError;
  @patch update(@path id: int32, @body body: Update<Order>): Order | ApiError;
  @delete delete(@path id: int32): void | ApiError;
}

@route("/structures")
@tag("Structures")
interface Structures {
  @get list(): Structure[] | ApiError;
  @get read(@path id: int32): Structure | ApiError;
  @post create(@body body: Create<Structure>): Structure | ApiError;
  @patch update(@path id: int32, @body body: Update<Structure>): Structure | ApiError;
  @delete delete(@path id: int32): void | ApiError;
}

@route("/parts")
@tag("Parts")
interface Parts {
  @get list(): Part[] | ApiError;
  @get read(@path id: int32): Part | ApiError;
  @post create(@body body: Create<Part>): Part | ApiError;
  @patch update(@path id: int32, @body body: Update<Part>): Part | ApiError;
  @delete delete(@path id: int32): void | ApiError;
}

@route("/part-quantities")
@tag("PartQuantities")
interface PartQuantities {
  @get list(): PartQuantity[] | ApiError;
  @get read(@path id: int32): PartQuantity | ApiError;
  @post create(@body body: Create<PartQuantity>): PartQuantity | ApiError;
  @patch update(@path id: int32, @body body: Update<PartQuantity>): PartQuantity | ApiError;
  @delete delete(@path id: int32): void | ApiError;
}

// ==========================================
// Пользователи и производство
// ==========================================

@route("/users")
@tag("Users")
interface Users {
  @get list(): User[] | ApiError;
  @get read(@path id: int32): User | ApiError;
  @post create(@body body: Create<User>): User | ApiError;
  @patch update(@path id: int32, @body body: Update<User>): User | ApiError;
  @delete delete(@path id: int32): void | ApiError;
}

@route("/operators")
@tag("Operators")
interface Operators {
  @get list(): Operator[] | ApiError;
  @get read(@path id: int32): Operator | ApiError;
  @post create(@body body: Create<Operator>): Operator | ApiError;
  @patch update(@path id: int32, @body body: Update<Operator>): Operator | ApiError;
  @delete delete(@path id: int32): void | ApiError;
}

@route("/qualifications")
@tag("Qualifications")
interface Qualifications {
  @get list(): Qualification[] | ApiError;
  @get read(@path id: int32): Qualification | ApiError;
  @post create(@body body: Create<Qualification>): Qualification | ApiError;
  @patch update(@path id: int32, @body body: Update<Qualification>): Qualification | ApiError;
  @delete delete(@path id: int32): void | ApiError;
}

@route("/production-records")
@tag("ProductionRecords")
interface ProductionRecords {
  @get list(): ProductionRecord[] | ApiError;
  @get read(@path id: int32): ProductionRecord | ApiError;
  @post create(@body body: Create<ProductionRecord>): ProductionRecord | ApiError;
  @patch update(@path id: int32, @body body: Update<ProductionRecord>): ProductionRecord | ApiError;
  @delete delete(@path id: int32): void | ApiError;
}

@route("/fabrication-records")
@tag("FabricationRecords")
interface FabricationRecords {
  @get list(): FabricationRecord[] | ApiError;
  @get read(@path id: int32): FabricationRecord | ApiError;
  @post create(@body body: Create<FabricationRecord>): FabricationRecord | ApiError;
  @patch update(@path id: int32, @body body: Update<FabricationRecord>): FabricationRecord | ApiError;
  @delete delete(@path id: int32): void | ApiError;
}
