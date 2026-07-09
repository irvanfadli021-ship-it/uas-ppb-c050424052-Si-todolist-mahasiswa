import 'package:dio/dio.dart';
import '../../core/network/dio_client.dart';

class TodoService {
  final Dio _dio = DioClient().dio;

  Future<List<Map<String, dynamic>>> fetchCategories() async {
    final resp = await _dio.get('/api/kategoris');
    if (resp.statusCode == 200) {
      final body = resp.data;
      final data = body is Map<String, dynamic> ? body['data'] : body;
      if (data is List) {
        return data
            .whereType<Map>()
            .map((item) => Map<String, dynamic>.from(item))
            .toList();
      }
      throw Exception(
          'Format response kategori tidak dikenali: ${data.runtimeType}');
    }
    throw Exception('Failed to load categories');
  }

  Future<List<dynamic>> fetchTodos() async {
    final resp = await _dio.get('/api/todos');
    if (resp.statusCode == 200) {
      final body = resp.data;
      if (body is List) {
        return body;
      }
      if (body is Map<String, dynamic>) {
        final data = body['data'];
        if (data is List) {
          return data;
        }
      }
      throw Exception(
          'Format response todos tidak dikenali: ${body.runtimeType}');
    }
    throw Exception('Failed to load todos');
  }

  Future<Map<String, dynamic>> fetchTodo(String id) async {
    final resp = await _dio.get('/api/todos/$id');
    if (resp.statusCode == 200) {
      final body = resp.data;
      if (body is Map<String, dynamic>) {
        final data = body['data'];
        if (data is Map<String, dynamic>) {
          return data;
        }
        return body;
      }
      throw Exception(
          'Format response detail todo tidak dikenali: ${body.runtimeType}');
    }
    throw Exception('Failed to load todo');
  }

  Future<void> createTodo(Map<String, dynamic> payload) async {
    try {
      final resp = await _dio.post('/api/todos', data: payload);
      if (resp.statusCode != 201 && resp.statusCode != 200) {
        throw Exception('Failed to create');
      }
    } on DioException catch (e) {
      final body = e.response?.data;
      if (body is Map) {
        if (body['message'] != null)
          throw Exception(body['message'].toString());
        if (body['errors'] != null) {
          final errs = body['errors'];
          if (errs is Map && errs.values.isNotEmpty) {
            final first = errs.values.first;
            if (first is List && first.isNotEmpty) {
              throw Exception(first.first.toString());
            }
            throw Exception(first.toString());
          }
        }
      }
      throw Exception(e.message);
    }
  }

  Future<void> addSubtask(String todoId, Map<String, dynamic> payload) async {
    final resp = await _dio.post('/api/todos/$todoId/sub-tasks', data: payload);
    if (resp.statusCode != 201 && resp.statusCode != 200)
      throw Exception('Failed to add subtask');
  }

  Future<void> toggleSubtask(String subId, Map<String, dynamic> payload) async {
    final resp = await _dio.patch('/api/sub-tasks/$subId', data: payload);
    if (resp.statusCode != 200) throw Exception('Failed to toggle');
  }
}
