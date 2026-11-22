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
interface CustomerTypes {
  @get list(): CustomerType[] | ApiError;
  @get read(@path id: int32): CustomerType | ApiError;
}

@route("/roles")
interface Roles {
  @get list(): Role[] | ApiError;
  @get read(@path id: int32): Role | ApiError;
}

@route("/stages")
interface Stages {
  @get list(): Stage[] | ApiError;
  @get read(@path id: int32): Stage | ApiError;
}

// ==========================================
// Клиенты и заказы
// ==========================================

@route("/customers")
interface Customers {
  @get list(): Customer[] | ApiError;
  @get read(@path id: int32): Customer | ApiError;
  @post create(@body body: Customer): Customer | ApiError;
  @patch update(@path id: int32, @body body: Customer): Customer | ApiError;
  @delete delete(@path id: int32): void | ApiError;
}

@route("/orders")
interface Orders {
  @get list(): Order[] | ApiError;
  @get read(@path id: int32): Order | ApiError;
  @post create(@body body: Order): Order | ApiError;
  @patch update(@path id: int32, @body body: Order): Order | ApiError;
  @delete delete(@path id: int32): void | ApiError;
}

@route("/structures")
interface Structures {
  @get list(): Structure[] | ApiError;
  @get read(@path id: int32): Structure | ApiError;
  @post create(@body body: Structure): Structure | ApiError;
  @patch update(@path id: int32, @body body: Structure): Structure | ApiError;
  @delete delete(@path id: int32): void | ApiError;
}

@route("/parts")
interface Parts {
  @get list(): Part[] | ApiError;
  @get read(@path id: int32): Part | ApiError;
  @post create(@body body: Part): Part | ApiError;
  @patch update(@path id: int32, @body body: Part): Part | ApiError;
  @delete delete(@path id: int32): void | ApiError;
}

@route("/part-quantities")
interface PartQuantities {
  @get list(): PartQuantity[] | ApiError;
  @get read(@path id: int32): PartQuantity | ApiError;
  @post create(@body body: PartQuantity): PartQuantity | ApiError;
  @patch update(@path id: int32, @body body: PartQuantity): PartQuantity | ApiError;
  @delete delete(@path id: int32): void | ApiError;
}

// ==========================================
// Пользователи и производство
// ==========================================

@route("/users")
interface Users {
  @get list(): User[] | ApiError;
  @get read(@path id: int32): User | ApiError;
  @post create(@body body: User): User | ApiError;
  @patch update(@path id: int32, @body body: User): User | ApiError;
  @delete delete(@path id: int32): void | ApiError;
}

@route("/operators")
interface Operators {
  @get list(): Operator[] | ApiError;
  @get read(@path id: int32): Operator | ApiError;
  @post create(@body body: Operator): Operator | ApiError;
  @patch update(@path id: int32, @body body: Operator): Operator | ApiError;
  @delete delete(@path id: int32): void | ApiError;
}

@route("/qualifications")
interface Qualifications {
  @get list(): Qualification[] | ApiError;
  @get read(@path id: int32): Qualification | ApiError;
  @post create(@body body: Qualification): Qualification | ApiError;
  @patch update(@path id: int32, @body body: Qualification): Qualification | ApiError;
  @delete delete(@path id: int32): void | ApiError;
}

@route("/production-records")
interface ProductionRecords {
  @get list(): ProductionRecord[] | ApiError;
  @get read(@path id: int32): ProductionRecord | ApiError;
  @post create(@body body: ProductionRecord): ProductionRecord | ApiError;
  @patch update(@path id: int32, @body body: ProductionRecord): ProductionRecord | ApiError;
  @delete delete(@path id: int32): void | ApiError;
}

@route("/fabrication-records")
interface FabricationRecords {
  @get list(): FabricationRecord[] | ApiError;
  @get read(@path id: int32): FabricationRecord | ApiError;
  @post create(@body body: FabricationRecord): FabricationRecord | ApiError;
  @patch update(@path id: int32, @body body: FabricationRecord): FabricationRecord | ApiError;
  @delete delete(@path id: int32): void | ApiError;
}
