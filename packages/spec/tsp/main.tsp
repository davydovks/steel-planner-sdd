import "@typespec/http";
import "./domain/customers.tsp";
import "./domain/orders.tsp";
import "./domain/production.tsp";
import "./common/errors.tsp";
import "./api/routes.tsp";

@service(#{ title: "Steel Planner" })
namespace SteelPlanner;
