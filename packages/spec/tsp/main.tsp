import "@typespec/http";
import "@typespec/versioning";
import "./domain/customers.tsp";
import "./domain/orders.tsp";
import "./domain/production.tsp";
import "./common/errors.tsp";
import "./api/auth.tsp";
import "./api/routes.tsp";

using Http;
using Versioning;

@service(#{ title: "Steel Planner" })
@versioned(Versions)
namespace SteelPlanner {
  enum Versions {
    v1,
  }
}
