import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'todo_service.dart';

class TodosNotifier extends StateNotifier<AsyncValue<List<dynamic>>> {
  final TodoService _service;
  TodosNotifier(this._service) : super(const AsyncValue.loading()) {
    fetch();
  }

  Future<void> fetch() async {
    try {
      state = const AsyncValue.loading();
      final list = await _service.fetchTodos();
      state = AsyncValue.data(list);
    } catch (e, st) {
      state = AsyncValue.error(e, st);
    }
  }
}

final todoServiceProvider = Provider((ref) => TodoService());
final todosProvider = StateNotifierProvider<TodosNotifier, AsyncValue<List<dynamic>>>((ref) => TodosNotifier(ref.read(todoServiceProvider)));
