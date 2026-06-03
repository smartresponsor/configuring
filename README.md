# Configuring Config

`configuring/config` is the neutral contract package shared by producer components and administrative orchestration components.

It defines the grammar for configuration tools, variables, storage targets, descriptors, review/apply results, and component tool providers. It must not contain Administering UI code, EasyAdmin code, Doctrine entities, concrete writers, vendor-specific sections, or producer-specific business logic.

## Canon

- Producers expose concrete tools under their own component, usually `src/Service/Config/*Service.php`.
- Producers depend on this package, not on Administering.
- Administering depends on this package and discovers producer services through the shared interfaces/attributes.
- Editable variables must be explicitly declared by the producer tool; Administering must not infer variables from arbitrary imports, DTOs, or string constants.

## Managed variable operation contract

`ConfigVariableToolServiceInterface` is the transitional contract for producer tools that can be driven by Administering's generic dynamic form builder.

A producer config tool should declare variables through `managedVariables()`, expose current values through `loadVariableData()`, and accept reviewed/applied variable payloads through `saveVariables()` / `applyVariables()`.

Administering owns form rendering, field mapping, SQLite indexing, and central write orchestration. Producer components own the meaning of each tool and the business validation of submitted values.

## Wave 3 canon

`Configuring` is a neutral contract package. It must not expose producer tool contracts through an `Admin` namespace and producer components must not use Administering-specific service tags for configuration-tool discovery.

Canonical namespaces and tags:

- `App\Configuring\ServiceInterface\Tool\ConfigurationToolProviderInterface`
- `App\Configuring\Value\Tool\ConfigurationToolDefinition`
- `configuring.configuration_tool_provider`
- `configuring.config_tool`

Administering consumes those neutral contracts and tags. Producer components expose tools through them, while keeping business meaning and config-service engines inside the producer.

## Wave 4 canon: service-based tool discovery

`config/component/config_tools.yaml` is no longer an authoritative configuration-tool source. Producer components expose configurable tools as Symfony services implementing `ConfigToolServiceInterface`, normally under `src/Service/Config/`.

Administering discovers those services through the neutral `configuring.config_tool` service tag, reads their `descriptor()`, and derives form/index fields from `managedVariables()` when the service implements `ManagedConfigVariablesProviderInterface` / `ConfigVariableToolServiceInterface`.

The old YAML manifest pattern is intentionally retired because it duplicates service truth and can drift from producer code.

## Wave 5 canon: no producer-owned static configuration forms

Ordinary producer configuration tools should not expose component-specific Symfony `FormType` or form-data classes. The producer service declares `managedVariables()` and implements `ConfigVariableToolServiceInterface`; Administering maps those variables to a generic dynamic form at runtime.

`ConfigurationToolDefinition::formTypeClass` and `formDataClass` remain optional only for legacy or exceptional tools. They are not required when the service class implements `ConfigVariableToolServiceInterface`.


## Wave 7: producer-owned role hierarchy configuration tools

Producer configuration tools may represent business-policy configuration, not only low-level runtime knobs. Rolling now exposes `RollingConfigurationRoleHierarchyService` as a variable-driven tool under `src/Service/Config/`. Administering discovers it through the neutral `configuring.config_tool` contract and builds the form centrally.

The role hierarchy table remains read-only in direct EasyAdmin CRUD. State-changing hierarchy edits must stay in a reviewed Rolling-owned mutation flow. The configuration tool only declares bootstrap/default hierarchy policy variables and review requirements.

## Wave 8: reviewed Rolling hierarchy operations

Rolling role-hierarchy state changes are intentionally not exposed through direct EasyAdmin CRUD editing.
Producer-side tools may expose reviewed operations through `src/Service/Config/*Service.php` while the actual mutation semantics stay inside the producer component.

Current Rolling examples:

- `rolling.role_hierarchy` declares hierarchy policy variables.
- `rolling.role_hierarchy_mutation` reviews and applies one hierarchy edge mutation through Rolling-owned Doctrine services.
- `rolling.administration_catalog_sync` exposes the existing Rolling administration catalog synchronizer through the generic Configuring form flow.

Administering remains responsible for discovery, indexing, form rendering, and UI flow. Rolling remains responsible for role hierarchy validation and Doctrine writes.

## Wave 9: variable-form and hierarchy-mutation stabilization

Enum variables should publish their choices through `ConfigVariable::withChoices()`. Administering's dynamic form builder also tolerates legacy `metadata.choices`, but canonical producer tools should use typed constraints so validation and rendering read the same source.

Rolling role-hierarchy mutation review now performs the same core checks as apply, including existing-role validation and cycle prevention. A proposed enabled edge must not create a path back to its parent role. Review metadata may expose whether the edge already exists, whether it is enabled, and whether the cycle check is clear.
