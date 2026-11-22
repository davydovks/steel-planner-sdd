import "@typespec/http";

using Http;

namespace SteelPlanner;

@doc("Ошибка API")
@error
model ApiError {
  @statusCode statusCode: 400 | 404 | 409;
  code: int32;
  message: string;
}
