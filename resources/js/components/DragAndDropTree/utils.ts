import type { TreeNode } from 'util/types';


export function flattenTree(graph: array<TreeNode>, level?: number): TreeNode[]
{
    if (level === undefined) level = 0;

    let flattened: TreeNode[] = [];

    for (const node of graph)
    {
        node.level = level;
        flattened.push(node);

        // console.log(node.label);

        if (node.children && node.children.length > 0)
        {
            const flatChildren = flattenTree(node.children, level + 1);
            // console.log(flatChildren);
            // flattened.push(flatChildren);
            flattened = flattened.concat(flatChildren);
        }

        // console.log(flattened);
    }

    return flattened;
}
