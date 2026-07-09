import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'todo_notifier.dart';

class TodoDetailScreen extends ConsumerStatefulWidget {
  final String todoId;

  const TodoDetailScreen({Key? key, required this.todoId}) : super(key: key);

  @override
  ConsumerState<TodoDetailScreen> createState() => _TodoDetailScreenState();
}

class _TodoDetailScreenState extends ConsumerState<TodoDetailScreen> {
  Map<String, dynamic>? _todo;
  bool _loading = true;
  final _subController = TextEditingController();

  List<dynamic> get _subTasks {
    if (_todo == null) return const [];
    final snake = _todo!['sub_tasks'];
    if (snake is List) return snake;
    final camel = _todo!['subTasks'];
    if (camel is List) return camel;
    return const [];
  }

  String get _kategoriLabel {
    if (_todo == null) return 'Umum';
    final kategori = _todo!['kategori'];
    if (kategori is Map<String, dynamic>) {
      return (kategori['nama'] ?? kategori['name'] ?? 'Umum').toString();
    }
    if (kategori is String && kategori.isNotEmpty) return kategori;
    return 'Umum';
  }

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    try {
      final data = await ref.read(todoServiceProvider).fetchTodo(widget.todoId);
      setState(() => _todo = data);
    } catch (e) {
      ScaffoldMessenger.of(context)
          .showSnackBar(SnackBar(content: Text(e.toString())));
    } finally {
      setState(() => _loading = false);
    }
  }

  @override
  void dispose() {
    _subController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
          title: Text(
              _todo != null ? (_todo!['judul'] ?? 'Detail') : 'Todo Details'),
          actions: [
            IconButton(onPressed: () {}, icon: const Icon(Icons.edit)),
            IconButton(onPressed: () {}, icon: const Icon(Icons.delete)),
          ]),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : _todo == null
              ? const Center(child: Text('Tidak dapat memuat todo'))
              : Padding(
                  padding: const EdgeInsets.all(16.0),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const SizedBox(height: 12),
                      Text(_todo!['judul'] ?? '',
                          style: Theme.of(context).textTheme.titleLarge),
                      const SizedBox(height: 8),
                      Text(_todo!['deskripsi'] ?? '',
                          style: const TextStyle(color: Colors.white70)),
                      const SizedBox(height: 12),
                      Wrap(spacing: 8, children: [
                        Chip(label: Text(_kategoriLabel)),
                        Chip(label: Text(_todo!['prioritas'] ?? 'Normal')),
                        Chip(label: Text(_todo!['status'] ?? 'Belum')),
                      ]),
                      const SizedBox(height: 16),
                      const Text('Sub-tasks',
                          style: TextStyle(fontWeight: FontWeight.bold)),
                      const SizedBox(height: 8),
                      Expanded(
                        child: ListView.builder(
                          itemCount: _subTasks.length,
                          itemBuilder: (context, i) {
                            final s = _subTasks[i] as Map<String, dynamic>;
                            return CheckboxListTile(
                              value: s['is_selesai'] == 1 ||
                                  s['is_selesai'] == true,
                              title: Text(s['judul_subtask'] ?? ''),
                              onChanged: (val) async {
                                try {
                                  await ref
                                      .read(todoServiceProvider)
                                      .toggleSubtask(s['id'].toString(),
                                          {'is_selesai': val == true ? 1 : 0});
                                  await _load();
                                } catch (e) {
                                  ScaffoldMessenger.of(context).showSnackBar(
                                      SnackBar(content: Text(e.toString())));
                                }
                              },
                            );
                          },
                        ),
                      ),
                      Row(children: [
                        Expanded(
                            child: TextField(
                                controller: _subController,
                                decoration: const InputDecoration(
                                    labelText: 'Tambah sub-task'))),
                        IconButton(
                          icon: const Icon(Icons.add),
                          onPressed: () async {
                            final text = _subController.text.trim();
                            if (text.isEmpty) return;
                            try {
                              await ref.read(todoServiceProvider).addSubtask(
                                  widget.todoId, {'judul_subtask': text});
                              _subController.clear();
                              await _load();
                            } catch (e) {
                              ScaffoldMessenger.of(context).showSnackBar(
                                  SnackBar(content: Text(e.toString())));
                            }
                          },
                        ),
                      ])
                    ],
                  ),
                ),
    );
  }
}
